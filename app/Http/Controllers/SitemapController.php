<?php

namespace App\Http\Controllers;

use App\Models\ProjectAlbum;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = [
            route('public.inicio'),
            route('public.historia'),
            route('public.cultura'),
            route('public.contactos'),
            route('public.galeria'),
            route('public.proyectos'),
            route('public.documentos'),
            route('public.pqrs'),
        ];

        foreach (ProjectAlbum::query()->visibleAt()->orderBy('year')->pluck('year') as $year) {
            $urls[] = route('public.proyectos.album', $year);
        }

        return response()
            ->view('public.sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
