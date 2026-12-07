<?php

namespace App\Http\Controllers;

use App\Models\DocumentCategory;
use App\Services\AuditLogger;
use Illuminate\Http\Request;

class DocumentCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(DocumentCategory::query()->latest()->get());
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
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $category = DocumentCategory::create($data);
        AuditLogger::log('document_category.created', $category);

        if ($request->expectsJson()) {
            return response()->json($category, 201);
        }

        return back()->with('status', 'Categoría creada.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return response()->json(DocumentCategory::findOrFail($id));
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
        $category = DocumentCategory::findOrFail($id);
        $data = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $category->update($data);
        AuditLogger::log('document_category.updated', $category);

        if ($request->expectsJson()) {
            return response()->json($category);
        }

        return back()->with('status', 'Categoría actualizada.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = DocumentCategory::withCount('documents')->findOrFail($id);

        if ($category->documents_count > 0) {
            if (request()->expectsJson()) {
                return response()->json(['message' => 'No se puede eliminar la categoría porque tiene documentos asociados'], 422);
            }

            return back()->with('error', 'No se puede eliminar la categoría porque tiene documentos asociados.');
        }

        $category->delete();
        AuditLogger::log('document_category.deleted', $category);

        if (request()->expectsJson()) {
            return response()->json(['message' => 'Categoría eliminada']);
        }

        return back()->with('status', 'Categoría eliminada.');
    }
}
