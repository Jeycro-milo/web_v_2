@extends('public.layout')

@section('title', 'Periodo '.$album->year.' · Autoridades y comunidad')
@section('meta_title', 'Autoridades y comunidad '.$album->year.' | Resguardo Indígena de Yascual')
@section('meta_description', 'Álbum del periodo '.$album->year.' con la memoria del gobernador, la Honorable Corporación y la Guardia Indígena del Resguardo de Yascual.')
@section('canonical_url', route('public.proyectos.album', $album->year))

@section('content')
    <main class="bg-gradient-to-b from-amber-50 via-stone-50 to-white">
        <div class="mx-auto max-w-7xl px-6 pb-16 pt-10 lg:px-10 lg:pb-24">
            <a href="{{ route('public.proyectos') }}" class="inline-flex items-center gap-2 rounded-full border border-amber-200 bg-white/80 px-4 py-2 text-sm font-semibold text-amber-900 transition hover:bg-amber-100">
                <span aria-hidden="true">←</span> Autoridades y comunidad
            </a>

            @include('public.partials.project-album-design', ['album' => $album, 'headingLevel' => 1])
        </div>
    </main>
@endsection
