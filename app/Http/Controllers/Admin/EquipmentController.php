<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EquipmentController extends Controller
{
    public function index(): View
    {
        $equipment = Equipment::withCount('bookings')->orderBy('name')->paginate(10);

        return view('admin.equipment.index', compact('equipment'));
    }

    public function create(): View
    {
        return view('admin.equipment.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'stock' => ['required', 'integer', 'min:0', 'max:10000'],
            'is_active' => ['required', 'boolean'],
        ]);

        Equipment::create($validated);

        return redirect()->route('admin.equipment.index')->with('success', 'Peralatan berhasil ditambahkan.');
    }

    public function edit(Equipment $equipment): View
    {
        return view('admin.equipment.edit', compact('equipment'));
    }

    public function update(Request $request, Equipment $equipment): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'stock' => ['required', 'integer', 'min:0', 'max:10000'],
            'is_active' => ['required', 'boolean'],
        ]);

        $equipment->update($validated);

        return redirect()->route('admin.equipment.index')->with('success', 'Data peralatan berhasil diperbarui.');
    }

    public function destroy(Equipment $equipment): RedirectResponse
    {
        if ($equipment->bookings()->exists()) {
            return back()->withErrors(['equipment' => 'Peralatan ini tercatat pada riwayat booking. Nonaktifkan agar riwayat tetap utuh.']);
        }

        $equipment->delete();

        return redirect()->route('admin.equipment.index')->with('success', 'Peralatan berhasil dihapus.');
    }
}
