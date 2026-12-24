<?php

namespace App\Providers;
use App\Models\SiteSetting;
use App\Models\Footer;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
         View::composer(['layout.admin', 'layout.app', 'partials.footer'], function ($view) {
        $siteSettings = SiteSetting::firstOrCreate([]);
        $view->with('siteSettings', $siteSettings);
        $view->with('footer', Footer::firstOrCreate([], [
            'about_text' => $siteSettings->footer_text ?: 'Research-led study material, mock papers, test series and student accessories — crafted by educators and engineers, supplied to institutions, online educators and competition organisers.',
            'badge_text' => 'A venture of Aviansys Technologies',
            'company_links' => "Home|/\nAbout Us|/about-us\nCreators & Guides|/creators\nDomains|/domains\nServices|/services\nCareers|/careers\nContact Us|/contact",
            'product_links' => "Study material & workbooks|/services#study-material\nMock papers & test series|/services#mock-papers\nStudent accessories|/services#accessories\nContent licensing|/services#licensing\nAssessment consulting|/services#consulting",
            'email' => 'contact@aviansys-tech.com', 'phone' => '+91 86301 72681',
            'address' => 'Aviansys Technologies, India', 'hours' => 'Mon – Sat · 9:30 am – 6:30 pm IST',
            'terms_url' => '/terms-and-conditions', 'privacy_url' => '/privacy-policy', 'returns_url' => '/return-policy',
            'copyright_text' => 'AvianEdu · Aviansys Technologies Private Limited. All rights reserved.',
        ]));

});
    }
}

