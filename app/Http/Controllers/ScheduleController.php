<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\ScheduleProfile;
use App\Models\Specialist;
use App\Models\WorkDay;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    private const WEEK_DAYS = [
        0 => 'Понедельник',
        1 => 'Вторник',
        2 => 'Среда',
        3 => 'Четверг',
        4 => 'Пятница',
        5 => 'Суббота',
        6 => 'Воскресенье',
    ];

    public function index(Request $request): View
    {
        $profiles = ScheduleProfile::query()
            ->whereHas('specialist.business', fn ($query) => $query->where('user_id', $request->user()->id))
            ->with(['specialist.business'])
            ->orderByDesc('starts_on')
            ->paginate(20);

        return view('schedules.index', [
            'profiles' => $profiles,
            'weekDays' => self::WEEK_DAYS,
        ]);
    }

    public function create(Request $request, Specialist $specialist): View
    {
        $this->assertSpecialistAccess($request, $specialist);

        $profiles = $specialist->scheduleProfiles()
            ->with('workDays')
            ->orderByDesc('starts_on')
            ->get();

        return view('schedules.create', [
            'specialist' => $specialist->load('business'),
            'profiles' => $profiles,
            'weekDays' => self::WEEK_DAYS,
        ]);
    }

    public function store(Request $request, Specialist $specialist): RedirectResponse
    {
        $this->assertSpecialistAccess($request, $specialist);

        $validated = $request->validate([
            'starts_on' => ['required', 'date', 'after_or_equal:today'],
            'ends_on' => ['nullable', 'date', 'after_or_equal:starts_on'],
            'start' => ['required', 'array'],
            'start.*' => ['required', 'date_format:H:i'],
            'end' => ['required', 'array'],
            'end.*' => ['required', 'date_format:H:i'],
            'active' => ['nullable', 'array'],
        ]);

        foreach (self::WEEK_DAYS as $dayIndex => $dayLabel) {
            $isActive = isset($validated['active'][$dayIndex]);
            if (!$isActive) {
                continue;
            }

            if (($validated['end'][$dayIndex] ?? '') <= ($validated['start'][$dayIndex] ?? '')) {
                return back()->withErrors([
                    'schedule' => "Для дня {$dayLabel} конец смены должен быть позже начала.",
                ])->withInput();
            }
        }

        $startsOn = CarbonImmutable::parse($validated['starts_on']);

        DB::transaction(function () use ($specialist, $validated, $startsOn, $request): void {
            ScheduleProfile::query()
                ->where('specialist_id', $specialist->id)
                ->where(function ($query) use ($startsOn): void {
                    $query
                        ->whereNull('ends_on')
                        ->orWhereDate('ends_on', '>=', $startsOn->format('Y-m-d'));
                })
                ->update([
                    'ends_on' => $startsOn->subDay()->format('Y-m-d'),
                    'archived_at' => now(),
                ]);

            $profile = ScheduleProfile::query()->create([
                'specialist_id' => $specialist->id,
                'starts_on' => $startsOn->format('Y-m-d'),
                'ends_on' => $validated['ends_on'] ?? null,
                'created_by_user_id' => $request->user()->id,
            ]);

            foreach (self::WEEK_DAYS as $dayIndex => $dayLabel) {
                WorkDay::query()->create([
                    'specialist_id' => $specialist->id,
                    'schedule_profile_id' => $profile->id,
                    'day_of_week' => $dayIndex,
                    'start_time' => $validated['start'][$dayIndex] ?? '09:00',
                    'end_time' => $validated['end'][$dayIndex] ?? '18:00',
                    'is_active' => isset($validated['active'][$dayIndex]),
                ]);
            }
        });

        return redirect()
            ->route('schedules.create', $specialist)
            ->with('success', 'Новый график сотрудника создан. Старые пересекающиеся графики архивированы.');
    }

    private function assertSpecialistAccess(Request $request, Specialist $specialist): void
    {
        $exists = Business::query()
            ->where('id', $specialist->business_id)
            ->where('user_id', $request->user()->id)
            ->exists();

        abort_unless($exists, 403);
    }
}
