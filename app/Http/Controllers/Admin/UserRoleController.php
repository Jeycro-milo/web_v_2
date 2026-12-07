<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserRoleController extends Controller
{
    public function index()
    {
        $users = User::query()->with('role')->latest()->get();

        return view('admin.users', compact('users'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'role' => ['required', 'string', 'in:admin,super_admin'],
        ]);

        $role = Role::where('name', $data['role'])->firstOrFail();
        $user->update(['role_id' => $role->id]);

        AuditLogger::log('user.role_updated', $user, ['role' => $data['role']]);

        return back()->with('status', 'Rol actualizado');
    }

    public function updateProfile(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
        ]);

        $user->update($data);
        AuditLogger::log('user.profile_updated', $user, ['email' => $data['email']]);

        return back()->with('status', 'Usuario actualizado');
    }

    public function resetPassword(Request $request, User $user)
    {
        $data = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user->update([
            'password' => Hash::make($data['password']),
        ]);

        AuditLogger::log('user.password_reset', $user);

        return back()->with('status', 'Contraseña actualizada');
    }

    public function destroy(User $user)
    {
        $user->delete();
        AuditLogger::log('user.deleted', $user);

        return back()->with('status', 'Cuenta eliminada');
    }
}
