<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', [
            'users' => User::withCount('posts')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.users.form', ['user' => new User(['role' => 'editor'])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'role' => ['required', Rule::in(['admin', 'editor'])],
            'bio' => ['nullable', 'string', 'max:2000'],
            'password' => ['required', 'confirmed', Password::min(10)],
        ]);

        $data['is_admin'] = $data['role'] === 'admin';

        User::create($data);

        return redirect()->route('admin.users.index')->with('status', 'Team member added.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.form', ['user' => $user]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(['admin', 'editor'])],
            'bio' => ['nullable', 'string', 'max:2000'],
            'password' => ['nullable', 'confirmed', Password::min(10)],
        ]);

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        if ($user->id === auth()->id() && $data['role'] !== 'admin') {
            return back()->withErrors(['role' => 'You cannot remove your own owner access.']);
        }

        $data['is_admin'] = $data['role'] === 'admin';

        $user->update($data);

        return redirect()->route('admin.users.index')->with('status', 'Team member updated.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(['user' => 'You cannot delete your own account.']);
        }

        if ($user->isAdministrator() && User::where('is_admin', true)->count() <= 1) {
            return back()->withErrors(['user' => 'At least one owner account must remain.']);
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('status', 'Team member removed.');
    }
}
