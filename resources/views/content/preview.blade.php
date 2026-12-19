@extends('layout.app')
@section('title', 'Preview · '.($content->title ?: $content->content_id))
@section('content')
<section class="section-block"><div class="container"><span class="eyebrow">Preview</span><h1>{{ $content->title ?: $content->content_id }}</h1><div class="book-frame">{!! $content->preview_page_html ?: '<p>No preview is available yet.</p>' !!}</div><a class="btn btn-primary" href="{{ route('content.buy', $content) }}">Buy Now</a></div></section>
@endsection
