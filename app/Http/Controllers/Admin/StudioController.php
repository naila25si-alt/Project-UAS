<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Studio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StudioController extends Controller
{
    public function index(): View
    {
        $studios = Studio::withCount('bookings')->orderBy('name')->paginate(10);

        return view('admin.studios.index', compact('studios'));
    }

    public function create(): View
    {
        return view('admin.studios.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'subtitle' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'capacity' => ['required', 'integer', 'min:1', 'max:100'],
            'features' => ['nullable', 'string', 'max:1000'],
            'color' => ['nullable', 'string', 'max:20'],
            'price_per_hour' => ['required', 'numeric', 'min:0'],
            'is_active' => ['required', 'boolean'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $imagePath = $validated['image']->store('studios', 'public');

        if (! is_string($imagePath)) {
            throw ValidationException::withMessages(['image' => 'Gambar studio gagal disimpan. Silakan coba lagi.']);
        }

        unset($validated['image']);
        $validated['image'] = $imagePath;
        Studio::create($validated);

        return redirect()->route('admin.studios.index')->with('success', 'Studio berhasil ditambahkan.');
    }

    public function edit(Studio $studio): View
    {
        return view('admin.studios.edit', compact('studio'));
    }

    public function update(Request $request, Studio $studio): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'subtitle' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'capacity' => ['required', 'integer', 'min:1', 'max:100'],
            'features' => ['nullable', 'string', 'max:1000'],
            'color' => ['nullable', 'string', 'max:20'],
            'price_per_hour' => ['required', 'numeric', 'min:0'],
            'is_active' => ['required', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $oldImage = $studio->image;
        $newImage = $validated['image'] ?? null;
        unset($validated['image']);

        if ($newImage !== null) {
            $imagePath = $newImage->store('studios', 'public');

            if (! is_string($imagePath)) {
                throw ValidationException::withMessages(['image' => 'Gambar studio gagal disimpan. Silakan coba lagi.']);
            }

            $validated['image'] = $imagePath;
        }

        $studio->update($validated);

        if ($oldImage !== $studio->image) {
            $this->deleteUploadedImage($oldImage);
        }

        return redirect()->route('admin.studios.index')->with('success', 'Data studio berhasil diperbarui.');
    }

    public function destroy(Studio $studio): RedirectResponse
    {
        if ($studio->bookings()->exists()) {
            return back()->withErrors(['studio' => 'Studio ini memiliki riwayat booking. Nonaktifkan studio agar riwayat tetap tersimpan.']);
        }

        $imagePath = $studio->image;
        $studio->delete();
        $this->deleteUploadedImage($imagePath);

        return redirect()->route('admin.studios.index')->with('success', 'Studio berhasil dihapus.');
    }

    private function deleteUploadedImage(?string $imagePath): void
    {
        if ($imagePath !== null && str_starts_with($imagePath, 'studios/')) {
            Storage::disk('public')->delete($imagePath);
        }
    }
}
