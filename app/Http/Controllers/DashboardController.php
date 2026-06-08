<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Business;
use App\Models\Specialist;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $businesses = Business::query()
            ->where('user_id', $user->id)
            ->withCount('specialists')
            ->orderBy('name')
            ->get();

        $specialists = Specialist::query()
            ->whereHas('business', fn ($query) => $query->where('user_id', $user->id))
            ->with('business')
            ->orderBy('name')
            ->get();

        $appointments = Appointment::query()
            ->whereHas('business', fn ($query) => $query->where('user_id', $user->id))
            ->with(['business', 'specialist'])
            ->orderByDesc('appointment_date')
            ->orderByDesc('appointment_time')
            ->limit(20)
            ->get();

        return view('dashboard.index', [
            'businesses' => $businesses,
            'specialists' => $specialists,
            'appointments' => $appointments,
        ]);
    }
}
