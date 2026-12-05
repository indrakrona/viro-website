{!! '<'.'?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
@foreach ($entries as $e)
@foreach ($e['alt'] as $loc => $href)
  <url>
    <loc>{{ $href }}</loc>
@foreach ($e['alt'] as $l => $h)
    <xhtml:link rel="alternate" hreflang="{{ $l }}" href="{{ $h }}"/>
@endforeach
    <xhtml:link rel="alternate" hreflang="x-default" href="{{ $e['alt']['en'] }}"/>
@if($e['lastmod'])    <lastmod>{{ $e['lastmod'] }}</lastmod>
@endif
    <priority>{{ $e['priority'] }}</priority>
@if($loc === 'en')
@foreach ($e['images'] as $img)
    <image:image><image:loc>{{ $img['loc'] }}</image:loc><image:title>{{ $img['title'] }}</image:title></image:image>
@endforeach
@endif
  </url>
@endforeach
@endforeach
</urlset>
