<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use App\Models\PendingRegistration;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class UserManagementController extends Controller
{
    /**
     * Show the users list.
     */
    public function index(): View
    {
        $pendingUsers = PendingRegistration::all();
        $activeUsers = User::where('is_active', true)->with('role.permissions')->paginate(15);
        $roles = Role::with('permissions')->get();

        return view('admin.users', compact('pendingUsers', 'activeUsers', 'roles'));
    }

    /**
     * Generate activation code for pending user.
     */
    public function generateCode(PendingRegistration $pending): RedirectResponse
    {
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $pending->update(['activation_code' => $code]);

        return back()->with('success', "Código de activación generado para {$pending->name}: **{$code}**");
    }

    /**
     * Update user role and permissions.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'role_id' => ['required', 'exists:roles,id'],
        ]);

        $user->update(['role_id' => $request->role_id]);

        return back()->with('success', 'Usuario actualizado correctamente.');
    }

    /**
     * Update user individual permissions.
     */
    public function updatePermissions(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'permissions' => ['array'],
            'permissions.*' => ['exists:permissions,id'],
        ]);

        $user->permissions()->sync($request->permissions ?? []);

        return back()->with('success', 'Permisos del usuario actualizados correctamente.');
    }

    /**
     * Show user permissions in modal/sidebar.
     */
    public function show(User $user): View
    {
        $permissions = $user->role?->permissions ?? collect();
        $allPermissions = \App\Models\Permission::all();

        return view('admin.users.show', compact('user', 'permissions', 'allPermissions'));
    }

    public function edit(User $user): View
{
    return view('admin.users.edit', compact('user'));
}


public function updateInfo(Request $request, User $user): RedirectResponse
{
    $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email'],
        'password' => ['nullable', 'min:6'],
    ]);

    $user->name = $request->name;
    $user->email = $request->email;

    // Solo cambia contraseña si se escribe una nueva
    if ($request->filled('password')) {
        $user->password = Hash::make($request->password);
    }

    $user->save();

    return redirect()->route('admin.users.index')
        ->with('success', 'Usuario actualizado correctamente');
}

}
