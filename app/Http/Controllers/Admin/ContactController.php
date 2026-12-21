<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        return view('admin.contacts', [
            'contacts' => Contact::query()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $contact = Contact::query()->create($this->validatedData($request));
        AuditLogger::log('contact.created', $contact);

        return redirect()
            ->route('admin.contacts.index')
            ->with('status', 'Contacto agregado al directorio.');
    }

    public function update(Request $request, Contact $contact): RedirectResponse
    {
        $contact->update($this->validatedData($request));
        AuditLogger::log('contact.updated', $contact);

        return redirect()
            ->route('admin.contacts.index')
            ->with('status', 'Contacto actualizado.');
    }

    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'position' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:40', 'regex:/^[0-9+().\s-]+$/'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
