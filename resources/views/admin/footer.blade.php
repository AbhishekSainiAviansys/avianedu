@extends('layout.admin')

@section('title', 'Header & Footer · AvianEdu')

@section('content')
<section class="section-block"><div class="container admin-settings-page">
    <div class="admin-page-heading"><div><span class="eyebrow">Content setting</span><h1>Footer content</h1><p>Edit the text, links, and contact details shown across the public website.</p></div></div>
    @if(session('success'))<p class="admin-alert admin-alert-success" role="status">{{ session('success') }}</p>@endif
    @if($errors->any())<div class="admin-alert admin-alert-danger"><strong>Please correct these fields:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="post" action="{{ route('admin.footer.update') }}" class="admin-settings-form">@csrf @method('PUT')
        <div class="admin-settings-grid">
            <section class="card admin-settings-card"><div class="admin-card-heading"><div><span class="eyebrow">About</span><h2>Brand information</h2></div></div>
                <label>Footer description<textarea name="about_text" rows="5">{{ old('about_text', $footer->about_text) }}</textarea></label>
                <label>Badge text<input name="badge_text" value="{{ old('badge_text', $footer->badge_text) }}"></label>
                <label>Copyright text<input name="copyright_text" value="{{ old('copyright_text', $footer->copyright_text) }}"></label>
            </section>
            <section class="card admin-settings-card"><div class="admin-card-heading"><div><span class="eyebrow">Navigation</span><h2>Footer link columns</h2></div></div>
                <p class="muted small">Enter one link per line as <code>Label|/path</code>. External links may use a full https URL.</p>
                <label>Company links<textarea name="company_links" rows="8">{{ old('company_links', $footer->company_links) }}</textarea></label>
                <label>What we make links<textarea name="product_links" rows="8">{{ old('product_links', $footer->product_links) }}</textarea></label>
                <label>Terms URL<input name="terms_url" value="{{ old('terms_url', $footer->terms_url) }}"></label>
                <label>Privacy URL<input name="privacy_url" value="{{ old('privacy_url', $footer->privacy_url) }}"></label>
                <label>Return policy URL<input name="returns_url" value="{{ old('returns_url', $footer->returns_url) }}"></label>
            </section>
            <section class="card admin-settings-card"><div class="admin-card-heading"><div><span class="eyebrow">Contact</span><h2>Contact details</h2></div></div>
                <label>Email<input type="email" name="email" value="{{ old('email', $footer->email) }}"></label>
                <label>Phone<input name="phone" value="{{ old('phone', $footer->phone) }}"></label>
                <label>Studio / address<input name="address" value="{{ old('address', $footer->address) }}"></label>
                <label>Business hours<input name="hours" value="{{ old('hours', $footer->hours) }}"></label>
            </section>
            <section class="card admin-settings-card"><div class="admin-card-heading"><div><span class="eyebrow">Social</span><h2>Social profile URLs</h2></div></div>
                @foreach(['linkedin' => 'LinkedIn', 'youtube' => 'YouTube', 'facebook' => 'Facebook', 'instagram' => 'Instagram'] as $key => $label)
                    <label>{{ $label }} URL<input type="url" name="{{ $key }}_url" value="{{ old($key.'_url', $footer->{$key.'_url'}) }}" placeholder="https://"></label>
                @endforeach
            </section>
        </div>
        <button class="btn btn-primary" type="submit"><i data-lucide="save"></i> Save footer</button>
    </form>
</div></section>
@endsection
