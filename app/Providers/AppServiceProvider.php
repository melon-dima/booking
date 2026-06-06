<?php

namespace App\Providers;

use App\Domain\Booking\Repositories\AppointmentRepositoryInterface;
use App\Domain\Booking\Repositories\BusinessRepositoryInterface;
use App\Domain\Booking\Repositories\SpecialistRepositoryInterface;
use App\Domain\Booking\Repositories\WorkDayRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\EloquentAppointmentRepository;
use App\Infrastructure\Persistence\Eloquent\EloquentBusinessRepository;
use App\Infrastructure\Persistence\Eloquent\EloquentSpecialistRepository;
use App\Infrastructure\Persistence\Eloquent\EloquentWorkDayRepository;
use Illuminate\Support\ServiceProvider;
use Src\Modules\Appointment\Repositories\EloquentAppointmentRepository as ModulesEloquentAppointmentRepository;
use Src\Modules\Appointment\Repositories\AppointmentRepositoryInterface as ModulesAppointmentRepositoryInterface;
use Src\Modules\Business\Repositories\BusinessRepositoryInterface as ModulesBusinessRepositoryInterface;
use Src\Modules\Business\Repositories\EloquentBusinessRepository as ModulesEloquentBusinessRepository;
use Src\Modules\Specialist\Repositories\EloquentSpecialistRepository as ModulesEloquentSpecialistRepository;
use Src\Modules\Specialist\Repositories\SpecialistRepositoryInterface as ModulesSpecialistRepositoryInterface;
use Src\Modules\User\Repositories\EloquentUserRepository;
use Src\Modules\User\Repositories\UserRepositoryInterface;
use Src\Modules\WorkDay\Repositories\EloquentWorkDayRepository as ModulesEloquentWorkDayRepository;
use Src\Modules\WorkDay\Repositories\WorkDayRepositoryInterface as ModulesWorkDayRepositoryInterface;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(BusinessRepositoryInterface::class, EloquentBusinessRepository::class);
        $this->app->bind(SpecialistRepositoryInterface::class, EloquentSpecialistRepository::class);
        $this->app->bind(WorkDayRepositoryInterface::class, EloquentWorkDayRepository::class);
        $this->app->bind(AppointmentRepositoryInterface::class, EloquentAppointmentRepository::class);
        $this->app->bind(ModulesBusinessRepositoryInterface::class, ModulesEloquentBusinessRepository::class);
        $this->app->bind(ModulesSpecialistRepositoryInterface::class, ModulesEloquentSpecialistRepository::class);
        $this->app->bind(ModulesWorkDayRepositoryInterface::class, ModulesEloquentWorkDayRepository::class);
        $this->app->bind(ModulesAppointmentRepositoryInterface::class, ModulesEloquentAppointmentRepository::class);
        $this->app->bind(UserRepositoryInterface::class, EloquentUserRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
