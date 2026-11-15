<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        $this->authorizeAdmin();

        return view('admin.index', [
            'organizaciones' => User::where('role', 'organizacion')
                ->latest()
                ->paginate(10, ['*'], 'organizaciones'),
            'usuarios' => User::where('role', 'voluntario')
                ->latest()
                ->paginate(10, ['*'], 'usuarios'),
        ]);
    }

    public function approveOrganization(User $user): RedirectResponse
    {
        $this->authorizeAdmin();
        abort_unless($user->role === 'organizacion', 404);

        $user->update(['organizacion_aprobada' => true]);

        return redirect()->route('admin.index')->with('success', 'La organización fue aprobada.');
    }

    public function destroyOrganization(User $user): RedirectResponse
    {
        $this->authorizeAdmin();
        abort_unless($user->role === 'organizacion', 404);

        $user->delete();

        return redirect()->route('admin.index')->with('success', 'La organización fue eliminada.');
    }

    public function destroyUser(User $user): RedirectResponse
    {
        $this->authorizeAdmin();
        abort_unless($user->role === 'voluntario', 404);

        $user->delete();

        return redirect()->route('admin.index')->with('success', 'El usuario fue eliminado.');
    }

    private function authorizeAdmin(): void
    {
        abort_unless(auth()->user()?->role === 'admin', 403);
    }
}
