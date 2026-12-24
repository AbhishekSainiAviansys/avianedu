@extends('layout.admin')

@section('title', 'Settings · AvianEdu')

@section('content')
<section class="section-block"><div class="container admin-settings-page">
    <div class="admin-page-heading"><div><span class="eyebrow">Admin settings</span><h1>Control your storefront</h1><p>Manage homepage sections, brand colours, notifications and payment settings from one place.</p></div></div>
    @if(session('success'))<p class="admin-alert admin-alert-success" role="status">{{ session('success') }}</p>@endif
    @if($errors->any())<div class="admin-alert admin-alert-danger"><strong>Please correct these fields:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

    <form method="post" action="{{ route('admin.settings.update') }}" class="admin-settings-form">@csrf
        <div class="admin-settings-grid">
            <section class="card admin-settings-card"><div class="admin-card-heading"><div><span class="eyebrow">Brand</span><h2>Site identity</h2></div><i data-lucide="badge-check"></i></div>
                <label>Site name<input name="site_name" value="{{ old('site_name', $siteSettings->site_name) }}" required></label>
                <label>Logo path or URL<input name="site_logo" value="{{ old('site_logo', $siteSettings->site_logo) }}" placeholder="img/logo.svg"></label>
                <label>Header text<textarea name="header_text" rows="3">{{ old('header_text', $siteSettings->header_text) }}</textarea></label>
            </section>
            <section class="card admin-settings-card"><div class="admin-card-heading"><div><span class="eyebrow">Appearance</span><h2>Theme and colours</h2></div><i data-lucide="palette"></i></div>
                <!-- <label>Theme mode<select name="theme_mode"><option value="light" {{ old('theme_mode', $siteSettings->theme_mode) === 'light' ? 'selected' : '' }}>Light</option><option value="dark" {{ old('theme_mode', $siteSettings->theme_mode) === 'dark' ? 'selected' : '' }}>Dark</option></select></label> -->
                <label>Theme mode
                    <select name="theme_mode">
                        @foreach(['standard' => 'Standard', 'light' => 'Light', 'dark' => 'Dark'] as $value => $label)
                            <option value="{{ $value }}" {{ old('theme_mode', $siteSettings->theme_mode) === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Colour style<select name="color_mode"><option value="solid" {{ old('color_mode', $siteSettings->color_mode ?? 'solid') === 'solid' ? 'selected' : '' }}>Static / solid colour</option><option value="gradient" {{ old('color_mode', $siteSettings->color_mode ?? 'solid') === 'gradient' ? 'selected' : '' }}>Gradient colour</option></select></label>
                <div class="admin-color-row"><label>Primary<input type="color" name="primary_color" value="{{ old('primary_color', $siteSettings->primary_color) }}"></label><label>Gradient start<input type="color" name="gradient_start" value="{{ old('gradient_start', $siteSettings->gradient_start ?? '#0ea5e9') }}"></label><label>Gradient end<input type="color" name="gradient_end" value="{{ old('gradient_end', $siteSettings->gradient_end ?? '#2563eb') }}"></label></div>
                <div class="admin-color-row"><label>Heading 1<input type="color" name="heading1_color" value="{{ old('heading1_color', $siteSettings->heading1_color) }}"></label><label>Heading 2<input type="color" name="heading2_color" value="{{ old('heading2_color', $siteSettings->heading2_color) }}"></label><label>Paragraphs<input type="color" name="paragraph_color" value="{{ old('paragraph_color', $siteSettings->paragraph_color) }}"></label></div>
            </section>
            <section class="card admin-settings-card"><div class="admin-card-heading"><div><span class="eyebrow">Commerce</span><h2>Payments and email</h2></div><i data-lucide="credit-card"></i></div>
                <label>Razorpay status<select name="razorpay_status"><option value="active" {{ old('razorpay_status', $siteSettings->razorpay_status) === 'active' ? 'selected' : '' }}>Active</option><option value="inactive" {{ old('razorpay_status', $siteSettings->razorpay_status) === 'inactive' ? 'selected' : '' }}>Inactive</option></select></label>
                <label class="admin-checkbox"><input type="checkbox" name="email_notification" value="1" {{ old('email_notification', $siteSettings->email_notification) ? 'checked' : '' }}> Send Razorpay purchase notifications</label>
                <label>Notification email<input type="email" name="notification_email" value="{{ old('notification_email', $siteSettings->notification_email) }}" placeholder="admin@example.com"></label>
                <p class="muted small">The active Razorpay key pair remains managed in the credentials section on the dashboard.</p>
            </section>
        </div>
        <button class="btn btn-primary" type="submit"><i data-lucide="save"></i> Save settings</button>
    </form>

    <section class="card admin-settings-card admin-home-section-manager"><div class="admin-card-heading"><div><span class="eyebrow">Homepage</span><h2>Sections: add, update and show/hide</h2></div><i data-lucide="layout-template"></i></div>
        @if($activeHomePage)
            <p class="muted">Editing active version: <strong>{{ $activeHomePage->title }}</strong></p>
            <form method="post" action="{{ route('admin.home-pages.sections.store', $activeHomePage) }}" class="admin-section-form">@csrf
                <label>Section key<input name="section_key" placeholder="hero, browse, faq" required></label><label>Title<input name="title" placeholder="Section title" required></label><label>Order<input type="number" name="sort_order" value="0" min="0"></label>
                <label class="admin-section-html">HTML content<textarea name="html_content" rows="7" placeholder="Paste the approved HTML fragment" required></textarea></label><button class="btn btn-primary" type="submit">Add / replace section</button>
            </form>
            <div class="admin-section-list">@forelse($activeHomePage->sections as $section)
                <details class="admin-section-item"><summary><strong>{{ $section->title }}</strong><span class="admin-status {{ $section->is_visible ? 'is-visible' : 'is-hidden' }}">{{ $section->is_visible ? 'Visible' : 'Hidden' }}</span></summary>
                    <div class="admin-section-actions"><form method="post" action="{{ route('admin.home-sections.toggle', $section) }}">@csrf<button class="btn btn-outline small" type="submit">{{ $section->is_visible ? 'Hide section' : 'Show section' }}</button></form>
                        <form method="post" action="{{ route('admin.home-sections.update', $section) }}">@csrf @method('PUT')<label>Title<input name="title" value="{{ $section->title }}" required></label><label>Order<input type="number" name="sort_order" value="{{ $section->sort_order }}" min="0"></label><label>HTML content<textarea name="html_content" rows="7" required>{{ $section->html_content }}</textarea></label><button class="btn btn-primary small" type="submit">Update section</button></form>
                    </div>
                </details>
            @empty<p class="muted">No sections exist for the active homepage yet.</p>@endforelse</div>
        @else<p class="muted">Create and activate a homepage version first, then its sections can be managed here.</p><a class="btn btn-outline" href="{{ route('admin.home-pages') }}">Open homepage versions</a>@endif
    @if($activeHomePage)
        <!-- Advertisement Sections Management -->
        <h3>Advertisement Sections</h3>
        <p class="muted small">Manage advertisement sections that appear under the header</p>
        @forelse($activeHomePage->sections->where('section_key', 'advertisement') as $section)
            <details class="admin-section-item">
                <summary><strong>{{ $section->title }}</strong> · {{ $section->is_visible ? 'is-visible' : 'is-hidden' }}</summary>
                <div class="admin-section-actions">
                    <form method="post" action="{{ route('admin.home-sections.toggle', $section) }}">
                        @csrf<button class="btn btn-outline small" type="submit">{{ $section->is_visible ? 'Hide' : 'Show' }}</button></form>
                        <form method="post" action="{{ route('admin.home-sections.update', $section) }}" class="adm-stack" style="margin-top:10px">
                            @csrf @method('PUT')
                            <label>Title<input name="title" value="{{ $section->title }}" required></label>
                            <label>Order<input type="number" name="sort_order" value="{{ $section->sort_order }}" min="0"></label>
                            <label>HTML content<textarea name="html_content" rows="4" required>{{ $section->html_content }}</textarea></label>
                            <button class="btn btn-primary small" type="submit">Update</button>
                        </form>
                    </div>
                </details>
            @empty
                <p class="muted">No advertisement sections exist yet.</p>
            @endforelse

            <hr class="my-6">

            <!-- Create New Advertisement Section -->
            <h3>Add New Advertisement Section</h3>
            <p class="muted small">Add a new advertisement section that will appear under the header</p>
            <form method="post" action="{{ route('admin.home-pages.sections.store', $activeHomePage) }}" class="adm-stack">
                @csrf
                <input type="hidden" name="section_key" value="advertisement">
                <label>Title<input name="title" placeholder="Advertisement section title" required></label>
                <label>Order<input type="number" name="sort_order" value="2" min="0" step="1"></label>
                <label class="admin-section-html">HTML content<textarea name="html_content" rows="4" placeholder="Paste the advertisement HTML" required></textarea></label>
                <button class="btn btn-primary">Add Advertisement Section</button>
            </form>
        @endif
</section></div></section>
@endsection
