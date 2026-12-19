@extends('layout.app')
@section('title', 'Verify your email | AvianEdu')
@section('content')
<section class="section-block"><div class="container narrow-copy"><h1>Verify your email</h1><p>We sent a verification link to {{ auth()->user()->email }}. Verify it before making purchases.</p>
@if(session('status'))<p role="status">{{ session('status') }}</p>@endif
<form method="post" action="{{ route('verification.resend') }}">@csrf<button class="btn btn-primary">Resend verification email</button></form>
</div></section>
@endsection
