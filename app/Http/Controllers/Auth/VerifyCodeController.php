<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\PendingRegistration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class VerifyCodeController extends Controller
{
    /**
     * Show the activation code view.
     */
    public function show(): View
    {
        return view('auth.verify-code');
    }

    /**
     * Verify the code submitted by the user.
     */
    public function verify(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email', 'exists:pending_registrations'],
            'code' => ['required', 'string'],
        ]);

        $pending = PendingRegistration::where('email', $request->email)->first();

        if (!$pending) {
            return back()->withErrors(['email' => 'Email no encontrado en registros pendientes.']);
        }

        if (!$pending->isCodeValid($request->code)) {
            return back()->withErrors(['code' => 'El código de activación es incorrecto o ha expirado.']);
        }

        $user = $pending->activate();

        Auth::login($user);

        return redirect(route('dashboard'))->with('success', '¡Tu cuenta ha sido activada correctamente!');
    }
}
