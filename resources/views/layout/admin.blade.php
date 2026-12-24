@php
    $theme = ['standard' => 'blue', 'light' => 'light', 'dark' => 'dark'][$siteSettings->theme_mode ?? 'standard'] ?? 'blue';
    $hex = fn ($c) => $c ? '#' . ltrim($c, '#') : null;
@endphp
<!DOCTYPE html>
<html lang="en" data-theme="{{ $theme }}">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin · AvianEdu')</title>
    <link rel="icon" type="image/svg+xml" href="/img/favicon.svg">
    <link rel="stylesheet" href="/css/theme.css"><link rel="stylesheet" href="/css/style.css">
    <style>
        .admin-sidebar .admin-brand {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
}

.admin-sidebar .admin-brand > a {
    order: -1;
    width: 100%;
    margin-bottom: 8px;
}
    .admin-shell .admin-sidebar{--sb-bg:#f0eef8;--sb-ink:#3b3878;--sb-strong:#211f5c;--sb-soft:#7a76ad;--sb-line:#d6d2ea;--sb-active:#d9defa;--sb-accent:#2f55c8;
        display:flex;flex-direction:column;gap:0;overflow-y:auto;box-sizing:border-box;padding:12px;background:var(--sb-bg);color:var(--sb-ink);border-right:1px solid var(--sb-line);box-shadow:4px 0 20px rgba(80,60,140,.08)}
    .admin-sidebar .admin-brand{display:flex;flex-direction:column;align-items:flex-start;gap:4px;margin:0;padding:4px 8px 14px;border-bottom:1px solid var(--sb-line)}
    .admin-sidebar .admin-brand a{color:var(--sb-strong);text-decoration:none}
    .admin-sidebar .admin-brand-label{margin:0;padding:0;color:var(--sb-soft);font-size:.68rem;font-weight:600;letter-spacing:.08em}
    .admin-sidebar .admin-nav{display:flex;flex-direction:column;flex:none;gap:2px;margin:0;padding:10px 0;border-bottom:1px solid var(--sb-line)}
    .admin-sidebar .admin-nav a,.admin-sidebar .sb-group>summary{display:flex;align-items:center;gap:14px;margin:0;padding:10px 12px;border:0;border-radius:8px;background:transparent;color:var(--sb-ink);font-size:.9rem;font-weight:500;text-decoration:none;cursor:pointer}
    .admin-sidebar .admin-nav a:hover,.admin-sidebar .sb-group>summary:hover{background:#e6e3f5;color:var(--sb-strong)}
    .admin-sidebar .admin-nav a.active{background:var(--sb-active);color:var(--sb-strong);font-weight:600}
    .admin-sidebar .admin-nav a.active svg{color:var(--sb-accent)}
    .admin-sidebar :is(.admin-nav a,.sb-group>summary) svg{width:18px;height:18px;flex:none}
    .admin-sidebar :is(a,summary,button):focus-visible{outline:2px solid var(--sb-accent);outline-offset:-2px}
    .admin-sidebar .sb-section{padding:8px 0;border-bottom:1px solid var(--sb-line)}
    .admin-sidebar .sb-group>summary{list-style:none}
    .admin-sidebar .sb-group>summary::-webkit-details-marker{display:none}
    .admin-sidebar .sb-group>summary::after{content:"";width:6px;height:6px;margin-left:auto;border-right:2px solid var(--sb-soft);border-bottom:2px solid var(--sb-soft);transform:rotate(-45deg);transition:transform .15s}
    .admin-sidebar .sb-group[open]>summary::after{transform:rotate(45deg)}
    .admin-sidebar .sb-tree{list-style:none;margin:0 0 4px 21px;padding:0}
    .admin-sidebar .sb-tree li{position:relative;margin:0;padding-left:16px}
    .admin-sidebar .sb-tree li::before{content:"";position:absolute;left:0;top:0;bottom:0;border-left:1px solid #bdb8dd}
    .admin-sidebar .sb-tree li::after{content:"";position:absolute;left:0;top:50%;width:11px;border-top:1px solid #bdb8dd}
    .admin-sidebar .sb-tree li:last-child::before{bottom:50%}
    .admin-sidebar .sb-tree :is(a,span){display:flex;align-items:center;gap:10px;padding:7px 8px;border-radius:8px;color:var(--sb-ink);font-size:.84rem;text-decoration:none}
    .admin-sidebar .sb-tree a:hover{background:#e6e3f5}
    .admin-sidebar .sb-tree span{color:var(--sb-soft)}
    .admin-sidebar .sb-tree svg{width:15px;height:15px;color:var(--sb-soft)}
    .admin-sidebar .sb-foot{margin-top:auto;padding-top:10px}
    .admin-sidebar .sb-powered{display:block;padding:6px 8px 0;color:var(--sb-soft);font-size:.7rem}

    /* Sidebar toggle */
    .admin-sidebar .admin-brand{position:relative;min-height:52px;padding-right:44px}
    .admin-sidebar .sb-toggle{position:absolute;top:4px;right:0;display:grid;place-items:center;width:36px;height:36px;padding:0;border:0;border-radius:8px;background:transparent;color:var(--sb-ink);cursor:pointer}
    .admin-sidebar .sb-toggle:hover{background:#e6e3f5}
    .admin-sidebar .sb-toggle svg{width:20px;height:20px}
    @media (min-width:901px){
        html body.admin-shell .admin-topbar .admin-menu-toggle{display:none}
        html.sb-collapsed .admin-sidebar .sb-toggle{position:static;margin-top:6px}
    }
    html body.admin-shell{--sb-w:264px;display:block;margin:0}
    html body.admin-shell .admin-sidebar{position:fixed;inset:0 auto 0 0;width:var(--sb-w);height:auto;min-height:0;z-index:40;transition:width .2s,transform .2s,visibility .2s}
    html body.admin-shell .admin-main{margin-left:var(--sb-w);width:auto;min-width:0;transition:margin-left .2s}
    html body.admin-shell .admin-menu-toggle{display:inline-flex;align-items:center;justify-content:center;width:38px;height:38px;padding:0;cursor:pointer}
    @media (min-width:901px){
        html.sb-collapsed body.admin-shell{--sb-w:72px}
        html.sb-collapsed .admin-sidebar :is(.admin-brand-label,.admin-nav a span,.sb-group>summary span,.sb-tree,.sb-powered){display:none}
        html.sb-collapsed .admin-sidebar .admin-brand{align-items:center;padding-inline:0}
        html.sb-collapsed .admin-sidebar .admin-brand a>*{display:none}
        html.sb-collapsed .admin-sidebar .admin-brand a::after{content:"A";display:grid;place-items:center;width:36px;height:36px;border-radius:10px;background:var(--sb-accent);color:#fff;font-weight:700}
        html.sb-collapsed .admin-sidebar .admin-nav a,html.sb-collapsed .admin-sidebar .sb-group>summary{justify-content:center;gap:0;padding-inline:0}
        html.sb-collapsed .admin-sidebar .sb-group>summary::after{display:none}
    }
    @media (max-width:900px){
        html body.admin-shell .admin-main{margin-left:0}
        html body.admin-shell .admin-sidebar{transform:translateX(-100%);visibility:hidden}
        html body.admin-shell .admin-sidebar.is-open{transform:none;visibility:visible}
    }

    /* Header and footer */
    html body.admin-shell .admin-main{display:flex;flex-direction:column;min-height:100vh}
    html body.admin-shell .admin-content{flex:1 0 auto}
    html body.admin-shell .admin-topbar{position:sticky;top:0;z-index:30;display:flex;align-items:center;justify-content:flex-start;gap:14px;box-sizing:border-box;height:auto;min-height:66px;margin:0;padding:10px 24px;background:#fff;border-bottom:1px solid #d6d2ea;box-shadow:0 4px 18px rgba(80,60,140,.07)}
    html body.admin-shell .admin-topbar .admin-menu-toggle{flex:none;border:1px solid #d6d2ea;border-radius:10px;background:#f0eef8;color:#3b3878}
    html body.admin-shell .admin-breadcrumb{min-width:0;margin:0;color:#211f5c;font-size:.95rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
    html body.admin-shell .admin-breadcrumb span{margin:0 8px;color:#bdb8dd;font-weight:400}
    html body.admin-shell .admin-user-menu{display:flex;align-items:center;gap:10px;margin:0 0 0 auto;padding:5px 6px;background:#f0eef8;border:1px solid #d6d2ea;border-radius:999px}
    html body.admin-shell .admin-user-avatar{display:grid;place-items:center;flex:none;width:34px;height:34px;border-radius:50%;background:#a78bfa;color:#fff;font-weight:700}
    html body.admin-shell .admin-user-menu strong,html body.admin-shell .admin-user-menu small{display:block;max-width:180px;line-height:1.3;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
    html body.admin-shell .admin-user-menu strong{color:#211f5c;font-size:.85rem}
    html body.admin-shell .admin-user-menu small{color:#6b679e;font-size:.72rem}
    html body.admin-shell .admin-user-menu form{display:flex;margin:0}
    html body.admin-shell .admin-user-menu button{display:grid;place-items:center;width:34px;height:34px;padding:0;border:0;border-radius:50%;background:#fff;color:#3b3878;cursor:pointer}
    html body.admin-shell .admin-user-menu button:hover{background:#2f55c8;color:#fff}
    html body.admin-shell .admin-user-menu button svg{width:17px;height:17px}
    html body.admin-shell .admin-topbar :is(button):focus-visible{outline:2px solid #2f55c8;outline-offset:2px}
    html body.admin-shell .admin-footer{display:flex;flex-wrap:wrap;align-items:center;justify-content:center;gap:6px;margin:0;padding:16px 24px;background:#f0eef8;border-top:1px solid #d6d2ea;color:#6b679e;font-size:.8rem;text-align:center}
    html body.admin-shell .admin-footer strong{color:#211f5c}
    html body.admin-shell .admin-footer span{color:#bdb8dd}
    @media (max-width:900px){
        html body.admin-shell .admin-topbar{padding:10px 14px}
        html body.admin-shell .admin-user-menu>span:not(.admin-user-avatar){display:none}
    }

    /* Footer fixed to the bottom of the screen */
    html body.admin-shell .admin-footer{position:fixed;left:var(--sb-w);right:0;bottom:0;z-index:20;box-sizing:border-box;width:auto;min-height:52px;transition:left .2s}
    html body.admin-shell .admin-main{box-sizing:border-box;padding-bottom:64px}
    @media (max-width:900px){
        html body.admin-shell .admin-footer{left:0;padding:10px 14px;font-size:.74rem}
        html body.admin-shell .admin-main{padding-bottom:80px}
    }
        /* Standard (blue) and Light (grey) */
    /* html[data-theme="blue"] body.admin-shell{--admin-accent:#0779ac;--primary:#0779ac;--primary-dark:#055f87;--primary-soft:#e7f6fd;--ring:rgba(7,121,172,.3);--chrome-bg:#e7f6fd;--chrome-line:#c5e4f4} */
    html[data-theme="light"] body.admin-shell{--admin-accent:#334155;--primary:#334155;--primary-dark:#1e293b;--primary-soft:#eef1f5;--ring:rgba(51,65,85,.3);--chrome-bg:#f4f4f5;--chrome-line:#e4e4e7}

    /* html[data-theme="blue"] body.admin-shell .admin-sidebar{--sb-bg:#e7f6fd;--sb-ink:#17516f;--sb-strong:#0e2a3d;--sb-soft:#52788f;--sb-line:#c5e4f4;--sb-active:#c9e9fa;--sb-accent:#0779ac} */
    html[data-theme="light"] body.admin-shell .admin-sidebar{--sb-bg:#f4f4f5;--sb-ink:#3f3f46;--sb-strong:#18181b;--sb-soft:#71717a;--sb-line:#e4e4e7;--sb-active:#e4e4e7;--sb-accent:#334155}

    html:not([data-theme="dark"]) body.admin-shell .admin-sidebar :is(.admin-nav a,.sb-group>summary,.sb-tree a,.sb-toggle):hover{background:var(--sb-active)}
    html:not([data-theme="dark"]) body.admin-shell :is(.admin-footer,.admin-user-menu,.admin-menu-toggle){background:var(--chrome-bg);border-color:var(--chrome-line)}
    html:not([data-theme="dark"]) body.admin-shell .admin-topbar{border-color:var(--chrome-line)}
    html:not([data-theme="dark"]) body.admin-shell .admin-user-avatar{background:var(--admin-accent)}
        /* Standard theme sidebar */
        /* Standard theme sidebar: royal blue */
    html[data-theme="blue"] body.admin-shell .admin-sidebar{--sb-bg:#200666;--sb-ink:#fff;--sb-strong:#fff;--sb-soft:#cbd8ff;--sb-line:rgba(255,255,255,.16);--sb-active:rgba(255,255,255,.16);--sb-accent:#fff;border-right:0}
    html[data-theme="blue"] body.admin-shell .admin-sidebar :is(.admin-nav a,.sb-group>summary,.sb-tree a,.sb-toggle):hover{background:rgba(255,255,255,.16);color:#fff}
    html[data-theme="blue"] body.admin-shell .admin-sidebar .sb-tree li::before,
    html[data-theme="blue"] body.admin-shell .admin-sidebar .sb-tree li::after{border-color:rgba(255,255,255,.35)}
    html.sb-collapsed[data-theme="blue"] body.admin-shell .admin-sidebar .admin-brand a::after{color:#2150ea}
    /* Normal sidebar: Logo above toggle */
.admin-sidebar .admin-brand > a {
    order: -1;
}

/* Collapsed sidebar: Toggle above logo */
html.sb-collapsed .admin-sidebar .admin-brand {
    flex-direction: column;
}

html.sb-collapsed .admin-sidebar .admin-brand > .sb-toggle {
    order: 1;
}

html.sb-collapsed .admin-sidebar .admin-brand > a {
    order: 2;
}
/* Center logo icon when sidebar is collapsed */
html.sb-collapsed .admin-sidebar .admin-brand > a {
    width: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
    margin-left: 0;
    margin-right: 0;
}

html.sb-collapsed .admin-sidebar .admin-brand > a img {
    display: block;
    margin: 0 auto;
    object-position: center;
}

    </style>
    <script>try { if (localStorage.getItem('adminSidebarCollapsed') === '1') document.documentElement.classList.add('sb-collapsed'); } catch (e) {}</script>
    @stack('head')
</head>
<body class="admin-shell">
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="admin-brand"><button class="sb-toggle" type="button" aria-label="Toggle sidebar" aria-controls="adminSidebar" aria-expanded="true"><i data-lucide="panel-left"></i></button><a href="{{ route('admin.dashboard') }}" aria-label="AvianEdu admin home">@include('partials.logo')</a><span class="admin-brand-label">ADMIN</span></div>
        <nav class="admin-nav" aria-label="Admin navigation">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i data-lucide="layout-dashboard"></i><span>Dashboard</span></a>
            <a href="{{ route('admin.enquiries') }}" class="{{ request()->routeIs('admin.enquiries') ? 'active' : '' }}"><i data-lucide="mail"></i><span>Enquiries</span></a>
            <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users*') ? 'active' : '' }}"><i data-lucide="users"></i><span>Users</span></a>
            <a href="{{ route('admin.purchases') }}" class="{{ request()->routeIs('admin.purchases') ? 'active' : '' }}"><i data-lucide="shopping-bag"></i><span>Purchases</span></a>
            <a href="{{ route('admin.tracking') }}" class="{{ request()->routeIs('admin.tracking') ? 'active' : '' }}"><i data-lucide="activity"></i><span>Tracking</span></a>
        </nav>

        <div class="sb-section">
            <details class="sb-group" {{ request()->routeIs('admin.home-pages*', 'admin.footer*', 'admin.settings.*', 'admin.about-us*', 'admin.services*', 'admin.contact-us*', 'admin.what-we-make*', 'admin.study-material-workbooks*', 'admin.mock-papers-test-series*', 'admin.content-licensing*', 'admin.assessment-consulting*', 'admin.terms-conditions*', 'admin.privacy-policy*', 'admin.return-policy*', 'admin.contact-page*') ? 'open' : '' }}>
                <summary><i data-lucide="folder"></i><span>Website Setting</span></summary>
                <ul class="sb-tree">
                    <li><a class="{{ request()->routeIs('admin.home-pages*') ? 'active' : '' }}" href="{{ route('admin.home-pages') }}"><i data-lucide="file-text"></i>Home Page Content</a></li>
                    <li><a class="{{ request()->routeIs('admin.footer') ? 'active' : '' }}" href="{{ route('admin.footer') }}"><i data-lucide="file-text"></i>Header &amp; Footer</a></li>
                    <li><a class="{{ request()->routeIs('admin.about-us') ? 'active' : '' }}" href="{{ route('admin.about-us') }}"><i data-lucide="info"></i>About Us</a></li>
                    <li><a class="{{ request()->routeIs('admin.services') ? 'active' : '' }}" href="{{ route('admin.services') }}"><i data-lucide="loader"></i>Services</a></li>
                    <li><a class="{{ request()->routeIs('admin.contact-us') ? 'active' : '' }}" href="{{ route('admin.contact-us') }}"><i data-lucide="phone"></i>Contact Us</a></li>
                    <li><a class="{{ request()->routeIs('admin.what-we-make') ? 'active' : '' }}" href="{{ route('admin.what-we-make') }}"><i data-lucide="grid"></i>What we make</a></li>
                    <li><a class="{{ request()->routeIs('admin.study-material-workbooks') ? 'active' : '' }}" href="{{ route('admin.study-material-workbooks') }}"><i data-lucide="book-open"></i>Study material & workbooks</a></li>
                    <li><a class="{{ request()->routeIs('admin.mock-papers-test-series') ? 'active' : '' }}" href="{{ route('admin.mock-papers-test-series') }}"><i data-lucide="clipboard"></i>Mock papers & test series</a></li>
                    <li><a class="{{ request()->routeIs('admin.content-licensing') ? 'active' : '' }}" href="{{ route('admin.content-licensing') }}"><i data-lucide="file-text"></i>Content licensing</a></li>
                    <li><a class="{{ request()->routeIs('admin.assessment-consulting') ? 'active' : '' }}" href="{{ route('admin.assessment-consulting') }}"><i data-lucide="function-square"></i>Assessment consulting</a></li>
                    <li><a class="{{ request()->routeIs('admin.terms-conditions') ? 'active' : '' }}" href="{{ route('admin.terms-conditions') }}"><i data-lucide="menu"></i>Terms & Conditions</a></li>
                    <li><a class="{{ request()->routeIs('admin.privacy-policy') ? 'active' : '' }}" href="{{ route('admin.privacy-policy') }}"><i data-lucide="lock"></i>Privacy Policy</a></li>
                    <li><a class="{{ request()->routeIs('admin.return-policy') ? 'active' : '' }}" href="{{ route('admin.return-policy') }}"><i data-lucide="arrow-circle-left"></i>Return Policy</a></li>
                <li><a class="{{ request()->routeIs('admin.contact-page') ? 'active' : '' }}" href="{{ route('admin.contact-page') }}"><i data-lucide="phone"></i>Contact Page</a></li>
                    <li><a class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" href="{{ route('admin.settings.index') }}"><i data-lucide="settings-2"></i>General Settings</a></li>
                </ul>
            </details>
            
        </div>

        <div class="sb-foot">
            <span class="sb-powered">Powered by <strong>Aviansys Technologies</strong></span>
        </div>
    </aside>
    <div class="admin-main">
        <header class="admin-topbar">
            <button class="admin-menu-toggle" type="button" aria-label="Toggle sidebar" aria-controls="adminSidebar" aria-expanded="false"><i data-lucide="menu"></i></button>
            <div class="admin-breadcrumb">AvianEdu <span>/</span> Admin console</div>
            <div class="admin-user-menu"><span class="admin-user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span><span><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->email }}</small></span><form method="post" action="{{ route('admin.logout') }}">@csrf<button type="submit" title="Sign out" aria-label="Sign out"><i data-lucide="log-out"></i></button></form></div>
        </header>
        <main class="admin-content">@yield('content')</main>
        <!-- <footer class="admin-footer">Powered by <strong>Aviansys Technologies</strong><span>·</span> AvianEdu Admin Console</footer> -->
    </div>
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    <script>window.lucide?.createIcons();</script>
    <script>
    (function () {
        const root = document.documentElement;
        const sidebar = document.getElementById('adminSidebar');
        const buttons = document.querySelectorAll('.admin-menu-toggle, .sb-toggle');
        if (!sidebar || !buttons.length) return;
        const mobile = window.matchMedia('(max-width: 900px)');

        function sync() {
            const open = mobile.matches ? sidebar.classList.contains('is-open') : !root.classList.contains('sb-collapsed');
            buttons.forEach(function (button) { button.setAttribute('aria-expanded', String(open)); });
            sidebar.querySelectorAll('.admin-nav a, .sb-group > summary').forEach(function (item) {
                if (!mobile.matches && !open) item.title = item.textContent.trim();
                else item.removeAttribute('title');
            });
        }
        function setCollapsed(collapsed) {
            root.classList.toggle('sb-collapsed', collapsed);
            try { localStorage.setItem('adminSidebarCollapsed', collapsed ? '1' : '0'); } catch (e) {}
            sync();
        }
        function closeDrawer() { sidebar.classList.remove('is-open'); sync(); }

        buttons.forEach(function (button) {
            button.addEventListener('click', function () {
                if (mobile.matches) { sidebar.classList.toggle('is-open'); sync(); }
                else setCollapsed(!root.classList.contains('sb-collapsed'));
            });
        });
        // A submenu clicked on the icon rail expands the sidebar and opens it
        sidebar.querySelectorAll('.sb-group > summary').forEach(function (summary) {
            summary.addEventListener('click', function (event) {
                if (mobile.matches || !root.classList.contains('sb-collapsed')) return;
                event.preventDefault();
                setCollapsed(false);
                summary.parentElement.open = true;
            });
        });
        document.addEventListener('click', function (event) {
            if (sidebar.classList.contains('is-open') && !sidebar.contains(event.target) && !event.target.closest('.admin-menu-toggle')) closeDrawer();
        });
        document.addEventListener('keydown', function (event) { if (event.key === 'Escape') closeDrawer(); });
        mobile.addEventListener('change', closeDrawer);
        sync();
    })();
    </script>
    @stack('scripts')
</body>
</html>
