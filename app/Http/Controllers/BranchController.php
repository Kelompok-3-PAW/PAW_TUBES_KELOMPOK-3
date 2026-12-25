<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BranchController extends Controller
{
    public function index(Request $request): View
    {
        $query = Branch::query()->withCount(['users', 'transactions']);

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")->orWhere('address', 'like', "%{$search}%");
            });
        }

        $sort = in_array($request->query('sort'), ['name', 'created_at'], true) ? $request->query('sort') : 'id';
        $dir = $request->query('dir') === 'desc' ? 'desc' : 'asc';

        $branches = $query->orderBy($sort, $dir)->paginate(10)->withQueryString();

        return view('branches.index', compact('branches'));
    }

    public function create(): View
    {
        return view('branches.form', ['branch' => new Branch()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Branch::create($this->validated($request));

        return redirect()->route('branches.index')->with('success', 'Cabang berhasil ditambahkan.');
    }

    public function edit(Branch $branch): View
    {
        return view('branches.form', compact('branch'));
    }

    public function update(Request $request, Branch $branch): RedirectResponse
    {
        $branch->update($this->validated($request, $branch));

        return redirect()->route('branches.index')->with('success', 'Cabang berhasil diperbarui.');
    }

    public function destroy(Request $request, Branch $branch): RedirectResponse
    {
        if ($branch->id === $request->user()->branch_id) {
            return back()->with('error', 'Ini cabang tempat akun Anda terdaftar, jadi tidak bisa dihapus.');
        }

        DB::transaction(function () use ($branch) {
            // Akun staf cabang ini ikut dinonaktifkan; riwayat transaksi tetap tersimpan
            $branch->users()->where('role', User::ROLE_STAFF)->get()->each->delete();
            $branch->delete();
        });

        return redirect()->route('branches.index')->with('success', 'Cabang berhasil dihapus.');
    }

    private function validated(Request $request, ?Branch $branch = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('branches', 'name')->ignore($branch?->id)->withoutTrashed()],
            'address' => ['required', 'string', 'max:255'],
        ]);
    }
}