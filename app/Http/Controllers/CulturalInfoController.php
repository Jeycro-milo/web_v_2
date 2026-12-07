<?php

namespace App\Http\Controllers;

use App\Models\CulturalInfo;
use App\Services\AuditLogger;
use Illuminate\Http\Request;

class CulturalInfoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (request()->expectsJson()) {
            return response()->json(CulturalInfo::query()->orderBy('key')->get());
        }

        return view('admin.cultural-info', [
            'infos' => CulturalInfo::query()->orderBy('key')->get(),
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
            'key' => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
        ]);

        $info = CulturalInfo::create($data);
        AuditLogger::log('cultural_info.created', $info);

        if ($request->expectsJson()) {
            return response()->json($info, 201);
        }

        return back()->with('status', 'Información creada.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return response()->json(CulturalInfo::findOrFail($id));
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
        $info = CulturalInfo::findOrFail($id);
        $data = $request->validate([
            'key' => ['sometimes', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
        ]);

        $info->update($data);
        AuditLogger::log('cultural_info.updated', $info);

        if ($request->expectsJson()) {
            return response()->json($info);
        }

        return back()->with('status', 'Información actualizada.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $info = CulturalInfo::findOrFail($id);
        $info->delete();
        AuditLogger::log('cultural_info.deleted', $info);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Información eliminada']);
        }

        return back()->with('status', 'Información eliminada.');
    }
}
