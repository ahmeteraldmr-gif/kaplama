<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    /**
     * List all registered admin and standard users.
     */
    public function index(): View
    {
        return view('admin.users.index', [
            'users' => User::query()->orderByDesc('is_admin')->orderBy('id')->get(),
        ]);
    }

    /**
     * Show create user form.
     */
    public function create(): View
    {
        return view('admin.users.form', [
            'user' => new User(['is_admin' => true]),
        ]);
    }

    /**
     * Store a newly created user account.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160', Rule::unique('users', 'email')],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'is_admin' => $request->boolean('is_admin'),
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Yeni kullanıcı hesabı oluşturuldu.');
    }

    /**
     * Show edit user form.
     */
    public function edit(User $user): View
    {
        return view('admin.users.form', [
            'user' => $user,
        ]);
    }

    /**
     * Update user profile, admin role, or password.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ]);

        $wantsAdmin = $request->boolean('is_admin');

        if ($user->id === $request->user()?->id && ! $wantsAdmin) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['is_admin' => 'Oturum açtığınız kendi yönetici yetkinizi kaldıramazsınız.']);
        }

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'is_admin' => $wantsAdmin,
        ];

        if (! empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Kullanıcı bilgileri güncellendi.');
    }

    /**
     * Delete a user account (preventing self-deletion).
     */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()?->id) {
            return redirect()
                ->route('admin.users.index')
                ->withErrors(['user' => 'Aktif oturumdaki kendi hesabınızı silemezsiniz.']);
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Kullanıcı silindi.');
    }
}
