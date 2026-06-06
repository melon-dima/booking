<?php

namespace App\Http\Controllers;

use App\Application\Booking\BookingService;
use App\Domain\Booking\DTO\CreateAppointmentData;
use App\Domain\Booking\DTO\CreateSpecialistData;
use App\Domain\Booking\DTO\RegisterBusinessData;
use App\Domain\Booking\DTO\WorkDayData;
use App\Domain\Booking\Exceptions\BookingDomainException;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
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

    public function __construct(private readonly BookingService $bookingService)
    {
    }

    public function index(Request $request): View
    {
        $businesses = $this->bookingService->businessesWithSpecialists();
        $specialists = $this->bookingService->specialistsWithBusinessAndSchedule();

        $selectedSpecialist = null;
        $selectedDate = $request->string('date')->toString();
        $availableSlots = [];

        if ($request->filled('specialist_id') && $selectedDate !== '') {
            $selectedSpecialist = $specialists->firstWhere('id', (int) $request->integer('specialist_id'));
            if ($selectedSpecialist) {
                try {
                    $date = CarbonImmutable::createFromFormat('Y-m-d', $selectedDate);
                    if ($date) {
                        $availableSlots = $this->bookingService->availableSlotsForDate($selectedSpecialist, $date);
                    }
                } catch (\Exception) {
                    $availableSlots = [];
                }
            }
        }

        return view('booking.index', [
            'businesses' => $businesses,
            'specialists' => $specialists,
            'weekDays' => self::WEEK_DAYS,
            'availableSlots' => $availableSlots,
            'selectedSpecialistId' => $selectedSpecialist?->id,
            'selectedDate' => $selectedDate,
        ]);
    }

    public function registerBusiness(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'owner_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:40'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->bookingService->registerBusiness(new RegisterBusinessData(
            $validated['name'],
            $validated['owner_name'],
            $validated['phone'],
            $validated['description'] ?? null,
        ));

        return back()->with('success', 'Бизнес зарегистрирован.');
    }

    public function addSpecialist(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'business_id' => ['required', 'integer', 'exists:businesses,id'],
            'name' => ['required', 'string', 'max:120'],
            'profession' => ['required', 'string', 'max:120'],
            'appointment_interval_minutes' => ['required', 'integer', 'min:10', 'max:240'],
        ]);

        try {
            $this->bookingService->addSpecialist(new CreateSpecialistData(
                (int) $validated['business_id'],
                $validated['name'],
                $validated['profession'],
                (int) $validated['appointment_interval_minutes'],
            ));
        } catch (BookingDomainException $exception) {
            return back()->withErrors(['specialist' => $exception->getMessage()]);
        }

        return back()->with('success', 'Специалист добавлен.');
    }

    public function saveSchedule(Request $request, int $specialist): RedirectResponse
    {
        $validated = $request->validate([
            'start' => ['required', 'array'],
            'start.*' => ['required', 'date_format:H:i'],
            'end' => ['required', 'array'],
            'end.*' => ['required', 'date_format:H:i'],
            'active' => ['nullable', 'array'],
        ]);

        $days = [];
        foreach (self::WEEK_DAYS as $dayIndex => $dayName) {
            $isActive = isset($validated['active'][$dayIndex]);
            $days[] = new WorkDayData(
                $dayIndex,
                $validated['start'][$dayIndex] ?? '09:00',
                $validated['end'][$dayIndex] ?? '18:00',
                $isActive,
            );
        }

        try {
            $this->bookingService->saveSpecialistSchedule($specialist, $days);
        } catch (BookingDomainException $exception) {
            return back()->withErrors(['schedule' => $exception->getMessage()]);
        }

        return back()->with('success', 'График обновлен.');
    }

    public function bookAppointment(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'specialist_id' => ['required', 'integer', 'exists:specialists,id'],
            'appointment_date' => ['required', 'date_format:Y-m-d'],
            'appointment_time' => ['required', 'date_format:H:i'],
            'client_name' => ['required', 'string', 'max:120'],
            'client_phone' => ['required', 'string', 'max:40'],
        ]);

        try {
            $this->bookingService->bookAppointment(new CreateAppointmentData(
                (int) $validated['specialist_id'],
                $validated['client_name'],
                $validated['client_phone'],
                $validated['appointment_date'],
                $validated['appointment_time'],
            ));
        } catch (BookingDomainException $exception) {
            return back()->withErrors(['appointment' => $exception->getMessage()])->withInput();
        }

        return back()->with('success', 'Запись создана.');
    }
}
