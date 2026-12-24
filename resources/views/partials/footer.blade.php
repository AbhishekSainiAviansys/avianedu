<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-about">
                <a class="brand" href="{{ route('home') }}" aria-label="AvianEdu home">@include('partials.logo')</a>
                <p>{{ $footer->about_text }}</p>
                @if($footer->badge_text)<span class="footer-badge"><i data-lucide="shield-check"></i> {{ $footer->badge_text }}</span>@endif
                <div class="socials">
                    @foreach(['linkedin' => 'linkedin', 'youtube' => 'youtube', 'facebook' => 'facebook', 'instagram' => 'instagram'] as $key => $icon)
                        @if($footer->{$key.'_url'})<a href="{{ $footer->{$key.'_url'} }}" aria-label="{{ ucfirst($key) }}" target="_blank" rel="noopener"><i data-lucide="{{ $icon }}"></i></a>@endif
                    @endforeach
                </div>
            </div>
            <div><h4>Company</h4><ul class="footer-links">
                @foreach(preg_split('/\r?\n/', (string) $footer->company_links) as $line)
                    @php($parts = explode('|', $line, 2))
                    @if(count($parts) === 2 && trim($parts[0]) !== '')<li><a href="{{ trim($parts[1]) }}">{{ trim($parts[0]) }}</a></li>@endif
                @endforeach
            </ul></div>
            <div><h4>What we make</h4><ul class="footer-links">
                @foreach(preg_split('/\r?\n/', (string) $footer->product_links) as $line)
                    @php($parts = explode('|', $line, 2))
                    @if(count($parts) === 2 && trim($parts[0]) !== '')<li><a href="{{ trim($parts[1]) }}">{{ trim($parts[0]) }}</a></li>@endif
                @endforeach
            </ul></div>
            <div><h4>Connect with us</h4><ul class="footer-contact">
                @if($footer->email)<li><span class="ib"><i data-lucide="mail"></i></span><span><b>Email</b><a href="mailto:{{ $footer->email }}">{{ $footer->email }}</a></span></li>@endif
                @if($footer->phone)<li><span class="ib"><i data-lucide="phone"></i></span><span><b>Phone</b><a href="tel:{{ preg_replace('/[^+\d]/', '', $footer->phone) }}">{{ $footer->phone }}</a></span></li>@endif
                @if($footer->address)<li><span class="ib"><i data-lucide="map-pin"></i></span><span><b>Studio</b>{{ $footer->address }}</span></li>@endif
                @if($footer->hours)<li><span class="ib"><i data-lucide="clock-3"></i></span><span><b>Hours</b>{{ $footer->hours }}</span></li>@endif
            </ul></div>
        </div>
        <div class="footer-bottom"><span>&copy; {{ date('Y') }} {{ $footer->copyright_text }}</span>
            <div class="legal-links">
                @if($footer->terms_url)<a href="{{ $footer->terms_url }}">Terms &amp; Conditions</a>@endif
                @if($footer->privacy_url)<a href="{{ $footer->privacy_url }}">Privacy Policy</a>@endif
                @if($footer->returns_url)<a href="{{ $footer->returns_url }}">Return Policy</a>@endif
            </div>
        </div>
    </div>
</footer>
