@extends('layout.app')
@section('title', ($content->title ?: $content->content_id).' | AvianEdu')
@section('content')
<section class="section-block"><div class="container narrow-copy"><span class="eyebrow">{{ ucfirst($content->type) }} · {{ $content->class_name }} · {{ $content->subject_name }}</span><h1>{{ $content->title ?: $content->content_id }}</h1><p>{{ $content->description }}</p><p><strong>{{ $content->buy_status === 'free' ? 'Free' : '₹'.$content->price }}</strong></p><a class="btn btn-outline" href="{{ route('content.preview', $content) }}">Preview</a> <a class="btn btn-primary" href="{{ route('content.buy', $content) }}">Buy Now</a></div></section>
@endsection
