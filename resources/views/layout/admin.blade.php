<!doctype html>
<html lang="en" data-theme="blue">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin · AvianEdu')</title>
    <link rel="icon" type="image/svg+xml" href="/img/favicon.svg">
    <link rel="stylesheet" href="/css/theme.css"><link rel="stylesheet" href="/css/style.css">
    @stack('head')
</head>
<body class="admin-shell">
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="admin-brand"><a href="{{ route('admin.dashboard') }}" aria-label="AvianEdu admin home">@include('partials.logo')</a><span class="admin-brand-label">ADMIN CONSOLE</span></div>
        <nav class="admin-nav" aria-label="Admin navigation">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i data-lucide="layout-dashboard"></i><span>Dashboard</span></a>
            <a href="{{ route('admin.home-pages') }}" class="{{ request()->routeIs('admin.home-pages') ? 'active' : '' }}"><i data-lucide="home"></i><span>Home</span></a>
            <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users*') ? 'active' : '' }}"><i data-lucide="users"></i><span>Users</span></a>
            <a href="{{ route('admin.purchases') }}" class="{{ request()->routeIs('admin.purchases') ? 'active' : '' }}"><i data-lucide="shopping-bag"></i><span>Purchases</span></a>
            <a href="{{ route('admin.tracking') }}" class="{{ request()->routeIs('admin.tracking') ? 'active' : '' }}"><i data-lucide="activity"></i><span>Tracking</span></a>
            <a href="{{ route('admin.settings.index') }}" class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}"><i data-lucide="settings-2"></i><span>Settings</span></a>
            <a href="#" class="{{ false }}" data-dropdown="content-setting"><i data-lucide="folder"></i><span>Content Setting</span>
                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-left: auto; transform: rotate(90deg);"><line x1="6" y1="3" x2="6" y2="21"></line><line x1="12" y1="3" x2="12" y2="21"></line><line x1="18" y1="3" x2="18" y2="21"></line></svg>
            </a>
            <a href="#" class="{{ false }}" data-dropdown="one-only-setting"><i data-lucide="settings"></i><span>One Only Setting</span>
                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-left: auto; transform: rotate(90deg);"><line x1="6" y1="3" x2="6" y2="21"></line><line x1="12" y1="3" x2="12" y2="21"></line><line x1="18" y1="3" x2="18" y2="21"></line></svg>
            </a>
        </nav>

        <!-- Content Setting Dropdown -->
        <div class="admin-dropdown" id="content-setting">
            <a href="{{ route('admin.dashboard') }}" class="admin-dropdown-toggle"><i data-lucide="menu"></i></a>
            <div class="admin-dropdown-content">
                <a href="{{ route('admin.home-pages') }}">Home Page Content</a>
                <hr>
                <a href="{{ route('admin.settings.index') }}">Header & Footer</a>
                <a href="{{ route('admin.settings.index') }}">Shoe & Hide Options</a>
                <a href="{{ route('admin.settings.index') }}">Razorpay Settings</a>
                <a href="{{ route('admin.settings.index') }}">Email Notification</a>
                <a href="{{ route('admin.settings.index') }}">Credentials</a>
                <a href="{{ route('admin.settings.index') }}">Site Logo</a>
                <a href="{{ route('admin.settings.index') }}">Colour Theme</a>
                <a href="{{ route('admin.settings.index') }}">Heading1 Colour</a>
                <a href="{{ route('admin.settings.index') }}">Heading2 Colour</a>
                <a href="{{ route('admin.settings.index') }}">P Tag Colours</a>
            </div>
        </div>

        <!-- One Only Setting Dropdown -->
        <div class="admin-dropdown" id="one-only-setting">
            <a href="{{ route('admin.dashboard') }}" class="admin-dropdown-toggle"><i data-lucide="menu"></i></a>
            <div class="admin-dropdown-content">
                <span>General Settings</span>
                <hr>
                <a>Site Title</a>
                <a>Theme Mode</a>
                <a>Email Notifications</a>
            </div>
        </div>
        <div class="admin-sidebar-bottom"><span>Powered by</span><strong>Aviansys Technologies</strong></div>
    </aside>
    <div class="admin-main">
        <header class="admin-topbar">
            <button class="admin-menu-toggle" type="button" aria-label="Open admin menu" aria-controls="adminSidebar" aria-expanded="false"><i data-lucide="menu"></i></button>
            <div class="admin-breadcrumb">AvianEdu <span>/</span> Admin console</div>
            <div class="admin-user-menu"><span class="admin-user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span><span><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->email }}</small></span><form method="post" action="{{ route('admin.logout') }}">@csrf<button type="submit" title="Sign out"><i data-lucide="log-out"></i></button></form></div>
        </header>
        <main class="admin-content">@yield('content')</main>
        <footer class="admin-footer">Powered by <strong>Aviansys Technologies</strong><span>·</span> AvianEdu Admin Console</footer>
    </div>
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    <script>document.querySelector('.admin-menu-toggle')?.addEventListener('click', function () { const sidebar = document.getElementById('adminSidebar'); const open = sidebar.classList.toggle('is-open'); this.setAttribute('aria-expanded', open ? 'true' : 'false'); });</script>
    @stack('scripts')
</body>
</html>
