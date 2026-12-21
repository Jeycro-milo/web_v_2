<?php

namespace App\Http\Controllers;

use App\Helpers\ImageHelper;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PublicEventController extends Controller
{
    public function show(Event $event, ?string $slug = null): View|RedirectResponse
    {
        if ($slug !== $event->slug) {
            return redirect()->to($event->public_url, 301);
        }

        $event->load('images');
        $images = $event->images->flatMap(function ($image) use ($event) {
            return collect([
                [$image->file_path, $image->width, $image->height],
                [$image->file_path_2, $image->width_2, $image->height_2],
                [$image->file_path_3, $image->width_3, $image->height_3],
            ])->filter(fn (array $file) => filled($file[0]))
                ->map(fn (array $file) => [
                    'url' => url(ImageHelper::url($file[0])),
                    'alt' => $image->alt_text ?: $event->title,
                    'width' => $file[1] ?: 1200,
                    'height' => $file[2] ?: 800,
                ]);
        })->values();

        $description = Str::limit(
            trim(strip_tags((string) $event->description)) ?: 'Conoce los detalles de este evento del Resguardo Indígena de Yascual.',
            160
        );
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Event',
            'name' => $event->title,
            'description' => $description,
            'url' => $event->public_url,
        ];

        if ($images->isNotEmpty()) {
            $schema['image'] = $images->pluck('url')->unique()->values()->all();
        }

        if ($event->starts_at) {
            $schema['startDate'] = $event->starts_at->toIso8601String();
        }

        if ($event->ends_at) {
            $schema['endDate'] = $event->ends_at->toIso8601String();
        }

        if ($event->location) {
            $schema['location'] = [
                '@type' => 'Place',
                'name' => $event->location,
            ];
        }

        return view('public.evento', [
            'event' => $event,
            'images' => $images,
            'metaDescription' => $description,
            'metaImage' => $images->first()['url'] ?? asset('resguardo_de_yascual.png'),
            'metaImageAlt' => $images->first()['alt'] ?? 'Logo del Resguardo Indígena de Yascual',
            'eventSchema' => $schema,
        ]);
    }
}
