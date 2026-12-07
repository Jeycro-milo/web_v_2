<?php

namespace App\Http\Controllers;

use App\Models\Pqrs;
use App\Services\AuditLogger;
use Illuminate\Http\Request;

class PqrsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (request()->expectsJson()) {
            return response()->json(Pqrs::query()->latest()->get());
        }

        return view('admin.pqrs', [
            'pqrs' => Pqrs::query()->latest()->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        abort(405);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => ['required', 'string', 'in:peticion,queja,reclamo,sugerencia'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
        ]);

        $pqrs = Pqrs::create($data);
        AuditLogger::log('pqrs.created', $pqrs);

        if ($request->expectsJson()) {
            return response()->json($pqrs, 201);
        }

        return back()->with('status', 'PQRS enviada.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return response()->json(Pqrs::findOrFail($id));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        abort(405);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $pqrs = Pqrs::findOrFail($id);

        $data = $request->validate([
            'status' => ['sometimes', 'string', 'max:50'],
            'handled_by' => ['nullable', 'exists:users,id'],
        ]);

        if (array_key_exists('status', $data)) {
            $newStatus = $data['status'] ?? 'pendiente';

            if ($newStatus !== $pqrs->status) {
                $data['status_changed_at'] = $newStatus === 'pendiente' ? null : now();
            }
        }

        $pqrs->update($data);
        AuditLogger::log('pqrs.updated', $pqrs);

        if ($request->expectsJson()) {
            return response()->json($pqrs);
        }

        return back()->with('status', 'PQRS actualizada.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pqrs = Pqrs::findOrFail($id);
        $pqrs->delete();
        AuditLogger::log('pqrs.deleted', $pqrs);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'PQRS eliminada']);
        }

        return back()->with('status', 'PQRS eliminada.');
    }
}
