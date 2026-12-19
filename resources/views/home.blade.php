@extends('layout.app')

@if($homePage)
    @section('title', $homePage->title.' | AvianEdu')
    @section('content')
        @if($homeSections->isNotEmpty())
            @foreach($homeSections as $section)
                {!! $section->html_content !!}
            @endforeach
        @else
            {!! $homePage->html_content !!}
        @endif
    @endsection
@else
    @section('title', 'AvianEdu — Research-led educational content')
    @section('description', 'Research-led study material, mock papers and assessment solutions for modern classrooms.')
    @section('content')
        @include('home-new')
    @endsection
@endif
