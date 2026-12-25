<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceController extends Controller
{
    /** Admin & staf: daftar layanan (staf hanya melihat layanan aktif, tanpa tombol ubah). */
    public function index(Request $request): View
    {
        $isAdmin = $request->user()->isAdmin();

        $query = Service::query();

        if (! $isAdmin) {
            $query->where('is_active', true);
        }

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($isAdmin && in_array($request->query('status'), ['aktif', 'nonaktif'], true)) {
            $query->where('is_active', $request->query('status') === 'aktif');
        }

        $sort = in_array($request->query('sort'), ['name', 'price', 'created_at'], true) ? $request->query('sort') : 'name';
        $dir = $request->query('dir') === 'desc' ? 'desc' : 'asc';

        $services = $query->orderBy($sort, $dir)->paginate(10)->withQueryString();

        return view('services.index', compact('services'));
    }

    public function create(): View
    {
        return view('services.form', ['service' => new Service(['is_active' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        Service::create($this->validated($request));

        return redirect()->route('services.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Service $service): View
    {
        return view('services.form', compact('service'));
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $service->update($this->validated($request, $service));

        return redirect()->route('services.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        if ($service->details()->exists()) {
            return back()->with('error', 'Layanan sudah dipakai di transaksi dan tidak dapat dihapus. Nonaktifkan saja layanan ini.');
        }

        $service->delete();

        return redirect()->route('services.index')->with('success', 'Layanan berhasil dihapus.');
    }

    private function validated(Request $request, ?Service $service = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('services', 'name')->ignore($service?->id)],
            'price' => ['required', 'numeric', 'min:0', 'max:999999999'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
