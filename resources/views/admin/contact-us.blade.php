@extends('layout.admin')

@section('title', 'Contact Us · AvianEdu')

@section('content')
<section class="section-block"><div class="container admin-settings-page">
    <div class="admin-page-heading"><div><span class="eyebrow">Content setting</span><h1>Contact Us</h1><p>Edit the contact details shown across the public website.</p></div></div>
    @if(session('success'))<p class="admin-alert admin-alert-success" role="status">{{ session('success') }}</p>@endif
    @if($errors->any())<div class="admin-alert admin-alert-danger"><strong>Please correct these fields:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="post" action="{{ route('admin.update-contact-us') }}" class="admin-settings-form">@csrf @method('PUT')
        <div class="admin-settings-grid">
            <section class="card admin-settings-card"><div class="admin-card-heading"><div><span class="eyebrow">Contact</span><h2>Contact details</h2></div></div>
                <label>Email<input type="email" name="email" value="{{ old('email', $contactUs->email) }}"></label>
                <label>Phone<input name="phone" value="{{ old('phone', $contactUs->phone) }}"></label>
                <label>Studio / address<input name="address" value="{{ old('address', $contactUs->address) }}"></label>
                <label>Business hours<input name="hours" value="{{ old('hours', $contactUs->hours) }}"></label>
            </section>
        </div>
        <button class="btn btn-primary" type="submit"><i data-lucide="save"></i> Save contact us</button>
    </form>
</div></section>
@endsection