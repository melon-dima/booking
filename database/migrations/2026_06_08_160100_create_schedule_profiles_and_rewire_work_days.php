<?php

use App\Models\ScheduleProfile;
use App\Models\WorkDay;
use Carbon\CarbonImmutable;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedule_profiles', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('specialist_id')->constrained()->cascadeOnDelete();
            $table->date('starts_on');
            $table->date('ends_on')->nullable();
            $table->timestamp('archived_at')->nullable();
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['specialist_id', 'starts_on', 'ends_on'], 'schedule_profiles_period_idx');
        });

        Schema::table('work_days', function (Blueprint $table): void {
            $table->foreignId('schedule_profile_id')->nullable()->after('specialist_id')->constrained()->cascadeOnDelete();
        });

        // Convert existing one-version schedule into a profile starting today.
        $specialistIds = WorkDay::query()->distinct()->pluck('specialist_id');
        foreach ($specialistIds as $specialistId) {
            $profile = ScheduleProfile::query()->create([
                'specialist_id' => (int) $specialistId,
                'starts_on' => CarbonImmutable::today()->format('Y-m-d'),
                'ends_on' => null,
            ]);

            WorkDay::query()
                ->where('specialist_id', (int) $specialistId)
                ->update(['schedule_profile_id' => $profile->id]);
        }

        Schema::table('work_days', function (Blueprint $table): void {
            $table->dropUnique('work_days_specialist_id_day_of_week_unique');
            $table->unique(['schedule_profile_id', 'day_of_week'], 'work_days_profile_day_unique');
            $table->index(['specialist_id', 'day_of_week'], 'work_days_specialist_day_idx');
        });
    }

    public function down(): void
    {
        Schema::table('work_days', function (Blueprint $table): void {
            $table->dropUnique('work_days_profile_day_unique');
            $table->dropIndex('work_days_specialist_day_idx');
            $table->unique(['specialist_id', 'day_of_week']);
            $table->dropConstrainedForeignId('schedule_profile_id');
        });

        Schema::dropIfExists('schedule_profiles');
    }
};
