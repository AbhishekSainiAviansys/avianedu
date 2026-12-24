@extends('layout.admin')

@section('title', 'Home Page Content · AvianEdu')

@section('content')
<section class="section-block"><div class="container admin-settings-page">
    <div class="admin-page-heading"><div><span class="eyebrow">Content setting</span><h1>Home page content</h1><p>Create versioned homepage content and choose which version is public.</p></div></div>
    @if(session('success'))<p class="admin-alert admin-alert-success" role="status">{{ session('success') }}</p>@endif
    @if($errors->any())<div class="admin-alert admin-alert-danger"><strong>Please correct these fields:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <div class="admin-settings-grid">
        <section class="card admin-settings-card"><div class="admin-card-heading"><div><span class="eyebrow">New version</span><h2>Publish homepage content</h2></div></div>
            <form method="post" action="{{ route('admin.home-pages.store') }}">@csrf
                <label>Version title<input name="title" required placeholder="Homepage v2"></label>
                <label>Homepage HTML fragment<textarea name="html_content" rows="16" required placeholder="Paste the approved homepage HTML fragment"></textarea></label>
                <label class="admin-checkbox"><input type="checkbox" name="activate" value="1"> Activate immediately</label>
                <button class="btn btn-primary" type="submit">Save homepage version</button>
            </form>
        </section>
        <section class="card admin-settings-card"><div class="admin-card-heading"><div><span class="eyebrow">Versions</span><h2>Saved homepage versions</h2></div></div>
            @forelse($homePages as $page)
                <div class="admin-section-item"><div class="admin-line"><strong>{{ $page->title }}</strong><span class="admin-status {{ $page->is_active ? 'is-visible' : 'is-hidden' }}">{{ $page->is_active ? 'Active' : 'Draft' }}</span></div>
                    <p class="muted small">Version {{ $page->version }} · {{ $page->created_at->format('M j, Y') }}</p>
                    @unless($page->is_active)<form method="post" action="{{ route('admin.home-pages.activate', $page) }}">@csrf<button class="btn btn-outline small" type="submit">Activate version</button></form>@endunless
                </div>
            @empty<p class="muted">No homepage versions have been saved yet.</p>@endforelse
        </section>
    </div>
    @if($activeHomePage)
        <section class="card admin-settings-card admin-home-section-manager"><div class="admin-card-heading"><div><span class="eyebrow">Active version</span><h2>Homepage sections</h2></div></div>
            <p class="muted">{{ $activeHomePage->title }} · manage individual sections in General Settings.</p>
            <a class="btn btn-outline" href="{{ route('admin.settings.index') }}">Manage homepage sections</a>
        </section>
    @endif
</div></section>
@endsection
