<?php

namespace App\Http\Controllers;

use App\Models\Business;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BusinessController extends Controller
{
    public function index(Request $request): View
    {
        $businesses = Business::query()
            ->where('user_id', $request->user()->id)
            ->withCount('specialists')
            ->orderBy('name')
            ->paginate(15);

        return view('businesses.index', ['businesses' => $businesses]);
    }

    public function create(): View
    {
        return view('businesses.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;

        Business::query()->create($data);

        return redirect()->route('businesses.index')->with('success', 'Организация добавлена.');
    }

    public function edit(Request $request, Business $business): View
    {
        abort_if($business->user_id !== $request->user()->id, 403);

        return view('businesses.edit', ['business' => $business]);
    }

    public function update(Request $request, Business $business): RedirectResponse
    {
        abort_if($business->user_id !== $request->user()->id, 403);

        $business->update($this->validated($request));

        return redirect()->route('businesses.index')->with('success', 'Организация обновлена.');
    }

    public function destroy(Request $request, Business $business): RedirectResponse
    {
        abort_if($business->user_id !== $request->user()->id, 403);

        $business->delete();

        return redirect()->route('businesses.index')->with('success', 'Организация удалена.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'address' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:40'],
            'contact_email' => ['required', 'email', 'max:190'],
            'owner_name' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}
