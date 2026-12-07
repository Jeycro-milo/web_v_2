<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Document::query()->with('category');

        if ($search = request('q')) {
            $query->where('title', 'like', "%{$search}%");
        }

        if ($categoryId = request('category_id')) {
            $query->where('document_category_id', $categoryId);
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
            'document_category_id' => ['required', 'exists:document_categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'file' => ['required', 'file', 'mimes:pdf', 'max:20480'],
        ]);

        $path = $request->file('file')->store('documents', 'public');

        $document = Document::create([
            'document_category_id' => $data['document_category_id'],
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'file_path' => $path,
            'uploaded_by' => $request->user()->id,
        ]);

        AuditLogger::log('document.created', $document);

        if ($request->expectsJson()) {
            return response()->json($document, 201);
        }

        return back()->with('status', 'Documento subido.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return response()->json(Document::with('category')->findOrFail($id));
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
        $document = Document::findOrFail($id);

        $data = $request->validate([
            'document_category_id' => ['sometimes', 'exists:document_categories,id'],
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'file' => ['nullable', 'file', 'mimes:pdf', 'max:20480'],
        ]);

        if ($request->hasFile('file')) {
            Storage::disk('public')->delete($document->file_path);
            $data['file_path'] = $request->file('file')->store('documents', 'public');
        }

        $document->update($data);
        AuditLogger::log('document.updated', $document);

        if ($request->expectsJson()) {
            return response()->json($document);
        }

        return back()->with('status', 'Documento actualizado.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        $document = Document::findOrFail($id);
        $document->delete();
        AuditLogger::log('document.deleted', $document);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Documento eliminado (soft delete)']);
        }

        return back()->with('status', 'Documento eliminado.');
    }

    public function download(string $id)
    {
        $document = Document::findOrFail($id);

        return Storage::disk('public')->download($document->file_path);
    }

    public function restore(Request $request, string $id)
    {
        $document = Document::onlyTrashed()->findOrFail($id);

        if ($document->deleted_at?->lt(now()->subDays(8))) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'El periodo de recuperación expiró'], 422);
            }

            return back()->with('status', 'El periodo de recuperación expiró.');
        }

        $document->restore();
        AuditLogger::log('document.restored', $document);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Documento restaurado']);
        }

        return back()->with('status', 'Documento restaurado.');
    }

    public function forceDelete(Request $request, string $id)
    {
        if (! $request->boolean('confirm')) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Confirmación requerida'], 422);
            }

            return back()->with('status', 'Confirmación requerida.');
        }

        $document = Document::onlyTrashed()->findOrFail($id);
        Storage::disk('public')->delete($document->file_path);
        $document->forceDelete();
        AuditLogger::log('document.force_deleted', $document);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Documento borrado definitivamente']);
        }

        return back()->with('status', 'Documento borrado definitivamente.');
    }
}
