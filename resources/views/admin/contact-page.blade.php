@extends('layout.admin')

@section('title', 'Contact Page · AvianEdu')

@section('content')
<section class="section-block"><div class="container admin-settings-page">
    <div class="admin-page-heading"><div><span class="eyebrow">Content setting</span><h1>Contact Page</h1><p>Edit the contact page content shown on the public website.</p></div></div>
    @if(session('success'))<p class="admin-alert admin-alert-success" role="status">{{ session('success') }}</p>@endif
    @if($errors->any())<div class="admin-alert admin-alert-danger"><strong>Please correct these fields:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="post" action="{{ route('admin.contact-page.update') }}" class="admin-settings-form">@csrf @method('PUT')
        <div class="admin-settings-grid">
            <section class="card admin-settings-card"><div class="admin-card-heading"><div><span class="eyebrow">Contact Information</span><h2>Page Details</h2></div></div>
                <label>Page Key<input name="page_key" value="{{ old('page_key', $contactPage->page_key) }}"></label>
                <label>Title<input name="title" value="{{ old('title', $contactPage->title) }}"></label>
                <label>Body<textarea name="body" rows="5">{{ old('body', $contactPage->body) }}</textarea></label>
                <label>Extra Value<input name="extra_value" value="{{ old('extra_value', $contactPage->extra_value) }}"></label>
                <label>Email<input type="email" name="email" value="{{ old('email', $contactPage->email) }}"></label>
                <label>Phone<input name="phone" value="{{ old('phone', $contactPage->phone) }}"></label>
                <label>Address<input name="address" value="{{ old('address', $contactPage->address) }}"></label>
                <label>Business Hours<input name="hours" value="{{ old('hours', $contactPage->hours) }}"></label>
            </section>
        </div>
        <button class="btn btn-primary" type="submit"><i data-lucide="save"></i> Save contact page</button>
    </form>
</div></section>
@endsection
