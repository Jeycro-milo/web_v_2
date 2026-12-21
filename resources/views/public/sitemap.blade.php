<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
@foreach ($urls as $url)
    <url><loc>{{ $url }}</loc></url>
@endforeach
@foreach ($events as $event)
    <url>
        <loc>{{ $event->public_url }}</loc>
        @foreach ($event->images as $image)
            @foreach ([$image->file_path, $image->file_path_2, $image->file_path_3] as $path)
                @if ($imageUrl($path))
                    <image:image>
                        <image:loc>{{ $imageUrl($path) }}</image:loc>
                        <image:title>{{ $image->alt_text ?: $event->title }}</image:title>
                    </image:image>
                @endif
            @endforeach
        @endforeach
    </url>
@endforeach
</urlset>
