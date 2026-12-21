<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Image;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicEventSeoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('public');
    }

    public function test_public_event_page_has_canonical_metadata_structured_data_and_images(): void
    {
        $event = $this->createEventWithImage();

        $this->get($event->public_url)
            ->assertOk()
            ->assertSee($event->title)
            ->assertSee('rel="canonical" href="'.$event->public_url.'"', false)
            ->assertSee('property="og:title" content="'.$event->title.' | Eventos del Resguardo Indígena de Yascual"', false)
            ->assertSee('property="og:description"', false)
            ->assertSee('property="og:image"', false)
            ->assertSee('application/ld+json', false)
            ->assertSee('"@type":"Event"', false)
            ->assertSee('"name":"Festival del Ma\u00edz"', false)
            ->assertSee('alt="La comunidad celebra el Festival del Maíz"', false)
            ->assertSee('width="1600"', false)
            ->assertSee('height="900"', false)
            ->assertSee('loading="lazy"', false);
    }

    public function test_public_event_urls_redirect_to_the_current_slug(): void
    {
        $event = $this->createEventWithImage();

        $this->get(route('public.events.show', ['event' => $event->id, 'slug' => 'slug-anterior']))
            ->assertStatus(301)
            ->assertRedirect($event->public_url);
    }

    public function test_culture_gallery_and_sitemap_link_event_images_to_the_public_event_page(): void
    {
        $event = $this->createEventWithImage();
        $eventUrl = $event->public_url;

        $this->get(route('public.cultura'))
            ->assertOk()
            ->assertSee('href="'.$eventUrl.'"', false)
            ->assertSee('alt="La comunidad celebra el Festival del Maíz"', false)
            ->assertSee('width="1600"', false);

        $this->get(route('public.galeria'))
            ->assertOk()
            ->assertSee('href="'.$eventUrl.'"', false)
            ->assertSee('data-event-url="'.$eventUrl.'"', false);

        $this->get(route('public.sitemap'))
            ->assertOk()
            ->assertSee('xmlns:image="http://www.google.com/schemas/sitemap-image/1.1"', false)
            ->assertSee('<loc>'.$eventUrl.'</loc>', false)
            ->assertSee('<image:loc>'.url(Storage::disk('public')->url('images/festival-del-maiz.jpg')).'</image:loc>', false)
            ->assertSee('<image:title>La comunidad celebra el Festival del Maíz</image:title>', false);
    }

    private function createEventWithImage(): Event
    {
        $event = Event::query()->create([
            'title' => 'Festival del Maíz',
            'description' => 'Encuentro cultural de la comunidad.',
            'location' => 'Yascual',
            'starts_at' => now()->addDay(),
            'ends_at' => now()->addDay()->addHours(3),
        ]);

        Image::query()->create([
            'event_id' => $event->id,
            'title' => 'Fotografía principal',
            'alt_text' => 'La comunidad celebra el Festival del Maíz',
            'file_path' => 'images/festival-del-maiz.jpg',
            'width' => 1600,
            'height' => 900,
        ]);

        return $event;
    }
}
