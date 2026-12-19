@extends('layout.admin')
@section('title', 'Content preview · AvianEdu')
@section('content')<section class="section-block"><div class="container"><h1>{{ $content->title ?: $content->content_id }}</h1><div class="book-frame">{!! $content->preview_page_html !!}</div><p><a class="btn btn-outline" href="{{ route('admin.contents.edit', $content) }}">Edit</a></p></div></section>@endsection
