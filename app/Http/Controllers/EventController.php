<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Services\AuditLogger;
use Illuminate\Http\Request;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Event::query();

        if ($search = request('q')) {
            $query->where('title', 'like', "%{$search}%");
        }

        if (request()->boolean('with_deleted') && auth()->user()?->isSuperAdmin()) {
            $query->withTrashed();
        }

        return response()->json($query->latest()->get());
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
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'location' => ['nullable', 'string', 'max:255'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
        ]);

        $event = Event::create($data);
        AuditLogger::log('event.created', $event);

        if ($request->expectsJson()) {
            return response()->json($event, 201);
        }

        return back()->with('status', 'Evento creado.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return response()->json(Event::findOrFail($id));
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
        $event = Event::findOrFail($id);

        $data = $request->validate([
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'location' => ['nullable', 'string', 'max:255'],
            'starts_at' => ['sometimes', 'required', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
        ]);

        $event->update($data);
        AuditLogger::log('event.updated', $event);

        if ($request->expectsJson()) {
            return response()->json($event);
        }

        return back()->with('status', 'Evento actualizado.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $event = Event::findOrFail($id);
        $event->delete();
        AuditLogger::log('event.deleted', $event);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Evento eliminado (soft delete)']);
        }

        return back()->with('status', 'Evento eliminado.');
    }

    public function restore(Request $request, string $id)
    {
        $event = Event::onlyTrashed()->findOrFail($id);

        if ($event->deleted_at?->lt(now()->subDays(8))) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'El periodo de recuperación expiró'], 422);
            }

            return back()->with('status', 'El periodo de recuperación expiró.');
        }

        $event->restore();
        AuditLogger::log('event.restored', $event);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Evento restaurado']);
        }

        return back()->with('status', 'Evento restaurado.');
    }

    public function forceDelete(Request $request, string $id)
    {
        if (! $request->boolean('confirm')) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Confirmación requerida'], 422);
            }

            return back()->with('status', 'Confirmación requerida.');
        }

        $event = Event::onlyTrashed()->findOrFail($id);
        $event->forceDelete();
        AuditLogger::log('event.force_deleted', $event);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Evento borrado definitivamente']);
        }

        return back()->with('status', 'Evento borrado definitivamente.');
    }
}
