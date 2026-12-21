@extends('public.layout')

@section('title', 'PQRS')
@section('meta_title', 'PQRS del Resguardo Indígena de Yascual')
@section('meta_description', 'Presenta peticiones, quejas, reclamos y sugerencias ante el Resguardo Indígena de Yascual.')

@section('content')
    <section class="bg-slate-50 border-t border-slate-200">
        <div class="max-w-6xl mx-auto px-6 py-14">
            <h1 class="text-2xl font-semibold text-blue-700">PQRS</h1>
            <p class="mt-3 text-slate-600">Envía peticiones, quejas, reclamos o sugerencias.</p>

            <form action="{{ route('pqrs.store.public') }}" method="POST" class="mt-6 grid md:grid-cols-2 gap-4 rounded-2xl border border-yellow-200 bg-yellow-50/70 p-6 shadow-sm">
                @csrf
                <input class="border border-yellow-200 rounded-md px-3 py-2 bg-white text-slate-800 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-yellow-300" type="text" name="name" placeholder="Nombre" required>
                <input class="border border-yellow-200 rounded-md px-3 py-2 bg-white text-slate-800 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-yellow-300" type="email" name="email" placeholder="Correo" required>
                <select class="border border-yellow-200 rounded-md px-3 py-2 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-yellow-300" name="type" required>
                    <option value="">Tipo</option>
                    <option value="peticion">Petición</option>
                    <option value="queja">Queja</option>
                    <option value="reclamo">Reclamo</option>
                    <option value="sugerencia">Sugerencia</option>
                </select>
                <input class="border border-yellow-200 rounded-md px-3 py-2 bg-white text-slate-800 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-yellow-300" type="text" name="subject" placeholder="Asunto" required>
                <textarea class="border border-yellow-200 rounded-md px-3 py-2 md:col-span-2 bg-white text-slate-800 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-yellow-300" name="message" rows="4" placeholder="Mensaje" required></textarea>
                <button class="md:col-span-2 px-4 py-2 rounded-md bg-yellow-400 text-slate-900 hover:bg-yellow-500">Enviar PQRS</button>
            </form>
        </div>
    </section>
@endsection
