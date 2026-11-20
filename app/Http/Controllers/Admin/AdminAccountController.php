<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdminAccountRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminAccountController extends Controller
{
    public function index(): View
    {
        return view('admin.accounts.index', [
            'accounts' => User::query()
                ->where('role', User::ROLE_ADMIN)
                ->orderByDesc('is_active')
                ->orderBy('name')
                ->get(),
            'activeCount' => User::query()->activeAdmins()->count(),
            'maxActive' => User::MAX_ACTIVE_ADMINS,
        ]);
    }

    public function create(): View
    {
        return view('admin.accounts.create', [
            'account' => new User(['is_active' => true]),
        ]);
    }

    public function store(AdminAccountRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($data['is_active'] && User::query()->activeAdmins()->count() >= User::MAX_ACTIVE_ADMINS) {
            return back()
                ->withInput()
                ->withErrors(['is_active' => 'Maksimal 5 akun admin aktif. Nonaktifkan akun lain terlebih dahulu.']);
        }

        User::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => User::ROLE_ADMIN,
            'is_active' => $data['is_active'],
        ]);

        return redirect()
            ->route('admin.accounts.index')
            ->with('status', 'Akun admin berhasil ditambahkan.');
    }

    public function edit(User $account): View
    {
        abort_unless($account->isAdmin(), 404);

        return view('admin.accounts.edit', [
            'account' => $account,
        ]);
    }

    public function update(AdminAccountRequest $request, User $account): RedirectResponse
    {
        abort_unless($account->isAdmin(), 404);

        $data = $request->validated();

        if ($data['is_active'] && ! $account->is_active && User::query()->activeAdmins()->count() >= User::MAX_ACTIVE_ADMINS) {
            return back()
                ->withInput()
                ->withErrors(['is_active' => 'Maksimal 5 akun admin aktif. Nonaktifkan akun lain terlebih dahulu.']);
        }

        if (! $data['is_active'] && $account->is_active) {
            if ($account->is($request->user())) {
                return back()
                    ->withInput()
                    ->withErrors(['is_active' => 'Anda tidak dapat menonaktifkan akun yang sedang dipakai.']);
            }

            if (User::query()->activeAdmins()->count() <= 1) {
                return back()
                    ->withInput()
                    ->withErrors(['is_active' => 'Tidak dapat menonaktifkan akun admin aktif terakhir.']);
            }
        }

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $account->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'is_active' => $data['is_active'],
            ...(isset($data['password']) ? ['password' => $data['password']] : []),
        ]);

        return redirect()
            ->route('admin.accounts.index')
            ->with('status', 'Akun admin berhasil diperbarui.');
    }
}
