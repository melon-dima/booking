<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\Specialist;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SpecialistController extends Controller
{
    public function index(Request $request): View
    {
        $specialists = Specialist::query()
            ->whereHas('business', fn ($query) => $query->where('user_id', $request->user()->id))
            ->with('business')
            ->orderBy('name')
            ->paginate(20);

        return view('specialists.index', ['specialists' => $specialists]);
    }

    public function create(Request $request): View
    {
        $businesses = $this->businessOptions($request);

        return view('specialists.create', ['businesses' => $businesses]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $this->assertBusinessAccess($request, (int) $data['business_id']);

        Specialist::query()->create($data);

        return redirect()->route('specialists.index')->with('success', 'Сотрудник добавлен.');
    }

    public function edit(Request $request, Specialist $specialist): View
    {
        $this->assertSpecialistAccess($request, $specialist);

        return view('specialists.edit', [
            'specialist' => $specialist,
            'businesses' => $this->businessOptions($request),
        ]);
    }

    public function update(Request $request, Specialist $specialist): RedirectResponse
    {
        $this->assertSpecialistAccess($request, $specialist);
        $data = $this->validated($request);
        $this->assertBusinessAccess($request, (int) $data['business_id']);

        $specialist->update($data);

        return redirect()->route('specialists.index')->with('success', 'Сотрудник обновлен.');
    }

    public function destroy(Request $request, Specialist $specialist): RedirectResponse
    {
        $this->assertSpecialistAccess($request, $specialist);
        $specialist->delete();

        return redirect()->route('specialists.index')->with('success', 'Сотрудник удален.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'business_id' => ['required', 'integer', 'exists:businesses,id'],
            'name' => ['required', 'string', 'max:120'],
            'profession' => ['required', 'string', 'max:120'],
            'appointment_interval_minutes' => ['required', 'integer', 'min:10', 'max:240'],
        ]);
    }

    private function businessOptions(Request $request)
    {
        return Business::query()
            ->where('user_id', $request->user()->id)
            ->orderBy('name')
            ->get();
    }

    private function assertBusinessAccess(Request $request, int $businessId): void
    {
        $exists = Business::query()
            ->where('id', $businessId)
            ->where('user_id', $request->user()->id)
            ->exists();

        abort_unless($exists, 403);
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
