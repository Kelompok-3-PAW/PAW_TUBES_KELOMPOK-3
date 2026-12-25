<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::query()->with('branch');

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%");
            });
        }

        if (in_array($request->query('role'), [User::ROLE_ADMIN, User::ROLE_STAFF], true)) {
            $query->where('role', $request->query('role'));
        }

        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->query('branch_id'));
        }

        $sort = in_array($request->query('sort'), ['name', 'email', 'role', 'created_at'], true) ? $request->query('sort') : 'name';
        $dir = $request->query('dir') === 'desc' ? 'desc' : 'asc';

        $users = $query->orderBy($sort, $dir)->paginate(10)->withQueryString();
        $branches = Branch::orderBy('name')->get();

        return view('users.index', compact('users', 'branches'));
    }

    public function create(): View
    {
        return view('users.form', [
            'user' => new User(['role' => User::ROLE_STAFF]),
            'branches' => Branch::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        User::create($this->validated($request));

        return redirect()->route('users.index')->with('success', 'Akun pengguna berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('users.form', [
            'user' => $user,
            'branches' => Branch::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $this->validated($request, $user);

        // Kosongkan password di form = tidak mengubah password
        if (empty($data['password'])) {
            unset($data['password']);
        }

        // Admin tidak boleh menurunkan perannya sendiri (agar tidak terkunci)
        if ($user->id === $request->user()->id) {
            $data['role'] = User::ROLE_ADMIN;
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'Akun pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if ($user->transactions()->exists()) {
            return back()->with('error', 'Pengguna sudah mencatat transaksi sehingga tidak dapat dihapus.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'Akun pengguna berhasil dihapus.');
    }

    private function validated(Request $request, ?User $user = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user?->id)],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_STAFF])],
            'branch_id' => ['required_if:role,' . User::ROLE_STAFF, 'nullable', 'exists:branches,id'],
        ]);

        // Admin pusat tidak terikat ke cabang tertentu
        if ($data['role'] === User::ROLE_ADMIN) {
            $data['branch_id'] = null;
        }

        return $data;
    }
}
