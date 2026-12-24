<?php

namespace App\Http\Controllers;

use App\Models\HomePage;
use App\Models\Content;
use App\Models\ContentDetail;
use App\Models\ContentImage;
use App\Models\ContentPurchase;
use App\Models\ContentTracking;
use App\Models\Credential;
use App\Models\Footer;
use App\Models\HomePageSection;
use App\Models\SiteSetting;
use App\Models\User;
use App\Models\WebsitePage;
use App\Models\Enquiry;
use App\Models\ContactPage;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function loginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !$user->is_admin || !Hash::check($credentials['password'], $user->password)) {
            return back()->withErrors(['email' => 'The admin credentials are invalid.'])->withInput();
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function dashboard()
    {
        $status = request('status');
        $type = request('type');
        $contentQuery = Content::latest();
        if (in_array($status, ['active', 'hold', 'development', 'deleted'], true)) $contentQuery->where('status', $status);
        if (in_array($type, ['material', 'mock'], true)) $contentQuery->where('type', $type);

        $siteSettings = SiteSetting::firstOrCreate([]);

        return view('admin.dashboard', [
            'homePages' => HomePage::latest()->get(),
            'activeHomePage' => HomePage::active(),
            'contents' => $contentQuery->get(),
            'usersCount' => User::count(),
            'contentCount' => Content::count(),
            'purchaseCount' => ContentPurchase::where('status', 'paid')->count(),
            'purchaseMonth' => ContentPurchase::where('status', 'paid')->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])->count(),
            'purchaseYear' => ContentPurchase::where('status', 'paid')->whereBetween('created_at', [now()->startOfYear(), now()->endOfYear()])->count(),
            'credentials' => Credential::orderByDesc('id')->get(),
            'siteSettings' => $siteSettings,
        ]);
    }

    public function index()
    {
        return view('admin.home-pages', [
            'homePages' => HomePage::latest()->get(),
            'activeHomePage' => HomePage::active(),
        ]);
    }

    public function storeHomePage(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'html_content' => ['required', 'string'],
        ]);

        $homePage = HomePage::create([
            'title' => $data['title'],
            'html_content' => $data['html_content'],
            'version' => ((int) HomePage::max('version')) + 1,
            'created_by' => $request->user()->id,
        ]);

        if ($request->boolean('activate')) {
            $homePage->activate();
        }

        return back()->with('success', 'Homepage version saved.');
    }

    public function activateHomePage(HomePage $homePage)
    {
        $homePage->activate();

        return back()->with('success', 'Homepage activated.');
    }

    public function contentForm()
    {
        return view('admin.content-form', ['content' => new Content()]);
    }

    public function storeContent(Request $request)
    {
        $data = $this->validateContent($request);
        $data['added_by'] = $request->user()->id;
        $data['update_by'] = $request->user()->id;
        $content = Content::create($data);
        $this->syncContentChildren($request, $content);

        return redirect()->route('admin.dashboard')->with('success', 'Content saved.');
    }

    public function editContent(Content $content)
    {
        return view('admin.content-form', compact('content'));
    }

    public function updateContent(Request $request, Content $content)
    {
        $content->update(array_merge($this->validateContent($request), ['update_by' => $request->user()->id]));
        $this->syncContentChildren($request, $content);

        return redirect()->route('admin.dashboard')->with('success', 'Content updated.');
    }

    private function validateContent(Request $request): array
    {
        return $request->validate([
            'content_id' => ['required', 'string', 'max:120', Rule::unique('contents', 'content_id')->ignore($request->route('content'))],
            'type' => ['required', 'in:material,mock'],
            'class_name' => ['nullable', 'string', 'max:80'],
            'subject_name' => ['nullable', 'string', 'max:120'],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:5000'],
            'buy_status' => ['required', 'in:free,paid'],
            'price' => ['required', 'numeric', 'min:0'],
            'preview_page_html' => ['nullable', 'string'],
            'complete_html' => ['required', 'string'],
            'status' => ['required', 'in:active,deleted,hold,development'],
            'rating' => ['nullable', 'numeric', 'between:0,5'],
        ]);
    }

    private function syncContentChildren(Request $request, Content $content): void
    {
        DB::transaction(function () use ($request, $content) {
            $content->details()->delete();
            foreach ($request->input('details', []) as $index => $detail) {
                if (!empty($detail['heading'])) {
                    ContentDetail::create(['content_id' => $content->id, 'heading' => $detail['heading'], 'value' => $detail['value'] ?? null, 'sort_order' => $index]);
                }
            }

            $content->images()->delete();
            foreach ($request->input('images', []) as $index => $image) {
                if (!empty($image['image_url'])) {
                    ContentImage::create(['content_id' => $content->id, 'image_url' => $image['image_url'], 'alt_text' => $image['alt_text'] ?? null, 'height' => $image['height'] ?: null, 'width' => $image['width'] ?: null, 'sort_order' => $index]);
                }
            }
        });
    }

    public function users()
    {
        return view('admin.users', ['users' => User::latest()->paginate(25)]);
    }

    public function userPurchases(User $user)
    {
        return view('admin.user-purchases-enhanced', ['user' => $user, 'purchases' => $user->purchases()->with('content')->latest()->paginate(25)]);
    }

    public function purchases()
    {
        return view('admin.purchases', [
            'purchases' => ContentPurchase::with(['user', 'content'])->latest()->paginate(25),
        ]);
    }

    public function tracking(Request $request, ?User $user = null)
    {
        $days = max(1, min(365, (int) $request->input('days', 30)));
        $query = ContentTracking::with(['content', 'user'])->where('created_at', '>=', now()->subDays($days));
        if ($user) $query->where('user_id', $user->id);
        $events = $query->latest()->paginate(50)->withQueryString();
        return view('admin.tracking-enhanced', compact('events', 'days', 'user'));
    }

    public function contentPreview(Content $content)
    {
        return view('admin.content-preview', compact('content'));
    }

    public function storeSection(Request $request, HomePage $homePage)
    {
        $data = $request->validate(['section_key' => ['required', 'string', 'max:120'], 'title' => ['required', 'string', 'max:160'], 'html_content' => ['required', 'string'], 'sort_order' => ['nullable', 'integer', 'min:0']]);
        $homePage->sections()->updateOrCreate(['section_key' => $data['section_key']], array_merge($data, ['is_visible' => true]));
        return back()->with('success', 'Homepage section saved.');
    }

    public function updateSection(Request $request, HomePageSection $section)
    {
        $data = $request->validate(['title' => ['required', 'string', 'max:160'], 'html_content' => ['required', 'string'], 'sort_order' => ['nullable', 'integer', 'min:0']]);
        $section->update($data);
        return back()->with('success', 'Homepage section updated.');
    }

    public function toggleSection(HomePageSection $section)
    {
        $section->update(['is_visible' => !$section->is_visible]);
        return back()->with('success', 'Homepage section visibility updated.');
    }

    public function storeCredential(Request $request)
    {
        $data = $request->validate(['title' => ['required', 'string', 'max:120'], 'public' => ['nullable', 'string', 'max:255'], 'private' => ['nullable', 'string', 'max:255'], 'api' => ['nullable', 'string'], 'desc' => ['nullable', 'string'], 'status' => ['required', 'string', 'max:20']]);
        Credential::create($data);
        return back()->with('success', 'Credential saved.');
    }

    public function updateCredential(Request $request, Credential $credential)
    {
        $data = $request->validate(['title' => ['required', 'string', 'max:120'], 'public' => ['nullable', 'string', 'max:255'], 'private' => ['nullable', 'string', 'max:255'], 'api' => ['nullable', 'string'], 'desc' => ['nullable', 'string'], 'status' => ['required', 'string', 'max:20']]);
        if (empty($data['private'])) unset($data['private']);
        $credential->update($data);
        return back()->with('success', 'Credential updated.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    public function settings()
    {
        return view('admin.settings', [
            'siteSettings' => SiteSetting::get(),
            'activeHomePage' => HomePage::active(),
            'credentials' => Credential::orderByDesc('id')->get(),
        ]);
    }

    public function updateSettings(Request $request)
    {
        $data = $request->validate([
            'site_name' => 'required|string|max:160',
            'header_text' => 'nullable|string',
            'site_logo' => 'nullable|string|max:255',
            'primary_color' => ['required', 'string', 'regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/'],
            'heading1_color' => ['required', 'string', 'regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/'],
            'heading2_color' => ['required', 'string', 'regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/'],
            'paragraph_color' => ['required', 'string', 'regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/'],
            'email_notification' => 'nullable|boolean',
            'notification_email' => 'nullable|email|max:160',
            'razorpay_status' => 'required|in:active,inactive',
            // 'theme_mode' => 'required|in:light,dark',
            'theme_mode' => 'required|in:standard,light,dark',
            'color_mode' => 'required|in:solid,gradient',
            'gradient_start' => ['required', 'string', 'regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/'],
            'gradient_end' => ['required', 'string', 'regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/'],
        ]);

        $data['email_notification'] = $request->boolean('email_notification');

        SiteSetting::get()->update($data);

        return back()->with('success', 'Settings updated successfully.');
    }

    public function footerSettings()
    {
        return view('admin.footer', ['footer' => Footer::firstOrCreate([])]);
    }

    public function updateFooter(Request $request)
    {
        $data = $request->validate([
            'about_text' => 'nullable|string|max:3000',
            'badge_text' => 'nullable|string|max:160',
            'company_links' => 'nullable|string|max:4000',
            'product_links' => 'nullable|string|max:4000',
            'email' => 'nullable|email|max:160',
            'phone' => 'nullable|string|max:80',
            'address' => 'nullable|string|max:255',
            'hours' => 'nullable|string|max:255',
            'linkedin_url' => 'nullable|url|max:500', 'youtube_url' => 'nullable|url|max:500',
            'facebook_url' => 'nullable|url|max:500', 'instagram_url' => 'nullable|url|max:500',
            'terms_url' => 'nullable|string|max:500', 'privacy_url' => 'nullable|string|max:500',
            'returns_url' => 'nullable|string|max:500', 'copyright_text' => 'nullable|string|max:255',
        ]);

        Footer::firstOrCreate([])->update($data);

        return back()->with('success', 'Footer content updated.');
    }

    public function aboutUs()
    {
        return view('admin.about-us', ['aboutUs' => $this->websitePageData('about-us', ['about_text' => 'body', 'badge_text' => 'extra_value'])]);
    }

    public function updateAboutUs(Request $request)
    {
        return $this->saveWebsitePage($request, 'about-us', [
            'about_text' => 'body', 'badge_text' => 'extra_value',
        ], [
            'about_text' => 'nullable|string|max:3000',
            'badge_text' => 'nullable|string|max:160',
        ], 'About Us content updated.');
    }

    public function services()
    {
        return view('admin.services', ['services' => $this->websitePageData('services', ['service_name' => 'title', 'service_description' => 'body'])]);
    }

    public function updateServices(Request $request)
    {
        return $this->saveWebsitePage($request, 'services', [
            'service_name' => 'title', 'service_description' => 'body',
        ], [
            'service_name' => 'nullable|string|max:255',
            'service_description' => 'nullable|string|max:3000',
        ], 'Services content updated.');
    }

    public function contactUs()
    {
        return view('admin.contact-us', ['contactUs' => $this->websitePageData('contact-us', ['email' => 'email', 'phone' => 'phone', 'address' => 'address', 'hours' => 'hours'])]);
    }

    public function updateContactUs(Request $request)
    {
        return $this->saveWebsitePage($request, 'contact-us', [
            'email' => 'email', 'phone' => 'phone', 'address' => 'address', 'hours' => 'hours',
        ], [
            'email' => 'nullable|email|max:160',
            'phone' => 'nullable|string|max:80',
            'address' => 'nullable|string|max:255',
            'hours' => 'nullable|string|max:255',
        ], 'Contact Us content updated.');
    }

    public function whatWeMake()
    {
        return view('admin.what-we-make', ['whatWeMake' => $this->websitePageData('what-we-make', ['product_name' => 'title', 'product_description' => 'body'])]);
    }

    public function updateWhatWeMake(Request $request)
    {
        return $this->saveWebsitePage($request, 'what-we-make', [
            'product_name' => 'title', 'product_description' => 'body',
        ], [
            'product_name' => 'nullable|string|max:255',
            'product_description' => 'nullable|string|max:3000',
        ], 'What we make content updated.');
    }

    public function studyMaterialWorkbooks()
    {
        return view('admin.study-material-workbooks', ['studyMaterialWorkbooks' => $this->websitePageData('study-material-workbooks', ['title' => 'title', 'description' => 'body'])]);
    }

    public function updateStudyMaterialWorkbooks(Request $request)
    {
        return $this->saveWebsitePage($request, 'study-material-workbooks', [
            'title' => 'title', 'description' => 'body',
        ], [
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:3000',
        ], 'Study material & workbooks content updated.');
    }

    public function mockPapersTestSeries()
    {
        return view('admin.mock-papers-test-series', ['mockPapersTestSeries' => $this->websitePageData('mock-papers-test-series', ['title' => 'title', 'description' => 'body'])]);
    }

    public function updateMockPapersTestSeries(Request $request)
    {
        return $this->saveWebsitePage($request, 'mock-papers-test-series', [
            'title' => 'title', 'description' => 'body',
        ], [
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:3000',
        ], 'Mock papers & test series content updated.');
    }

    public function contentLicensing()
    {
        return view('admin.content-licensing', ['contentLicensing' => $this->websitePageData('content-licensing', ['licensing_type' => 'title', 'terms' => 'body'])]);
    }

    public function updateContentLicensing(Request $request)
    {
        return $this->saveWebsitePage($request, 'content-licensing', [
            'licensing_type' => 'title', 'terms' => 'body',
        ], [
            'licensing_type' => 'nullable|string|max:255',
            'terms' => 'nullable|string|max:3000',
        ], 'Content licensing content updated.');
    }

    public function assessmentConsulting()
    {
        return view('admin.assessment-consulting', ['assessmentConsulting' => $this->websitePageData('assessment-consulting', ['consulting_type' => 'title', 'description' => 'body'])]);
    }

    public function updateAssessmentConsulting(Request $request)
    {
        return $this->saveWebsitePage($request, 'assessment-consulting', [
            'consulting_type' => 'title', 'description' => 'body',
        ], [
            'consulting_type' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:3000',
        ], 'Assessment consulting content updated.');
    }

    public function termsConditions()
    {
        return view('admin.terms-conditions', ['termsConditions' => $this->websitePageData('terms-conditions', ['terms_text' => 'body'])]);
    }

    public function updateTermsConditions(Request $request)
    {
        return $this->saveWebsitePage($request, 'terms-conditions', [
            'terms_text' => 'body',
        ], [
            'terms_text' => 'nullable|string|max:5000',
        ], 'Terms & Conditions content updated.');
    }

    public function privacyPolicy()
    {
        return view('admin.privacy-policy', ['privacyPolicy' => $this->websitePageData('privacy-policy', ['privacy_text' => 'body'])]);
    }

    public function updatePrivacyPolicy(Request $request)
    {
        return $this->saveWebsitePage($request, 'privacy-policy', [
            'privacy_text' => 'body',
        ], [
            'privacy_text' => 'nullable|string|max:5000',
        ], 'Privacy Policy content updated.');
    }

    public function returnPolicy()
    {
        return view('admin.return-policy', ['returnPolicy' => $this->websitePageData('return-policy', ['returns_text' => 'body'])]);
    }

    public function updateReturnPolicy(Request $request)
    {
        return $this->saveWebsitePage($request, 'return-policy', [
            'returns_text' => 'body',
        ], [
            'returns_text' => 'nullable|string|max:5000',
        ], 'Return Policy content updated.');
    }

    public function contactPage()
    {
        $contactPage = ContactPage::firstOrCreate(['page_key' => 'contact'], [
            'title' => 'Contact AvianEdu',
            'body' => 'Talk to our team about study materials, mock papers, test series, or institutional learning resources. We are happy to help students, educators, and schools find the right resources.',
            'email' => 'contact@aviansys-tech.com',
            'phone' => '+91 86301 72681',
            'address' => 'Aviansys Technologies, India',
            'hours' => 'Mon–Sat, 9:30 am–6:30 pm IST',
        ]);

        return view('admin.contact-page', compact('contactPage'));
    }

    public function updateContactPage(Request $request)
    {
        $data = $request->validate([
            'page_key' => 'required|in:contact',
            'title' => 'required|string|max:160',
            'body' => 'required|string|max:5000',
            'extra_value' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:160',
            'phone' => 'nullable|string|max:80',
            'address' => 'nullable|string|max:255',
            'hours' => 'nullable|string|max:255',
        ]);

        ContactPage::firstOrCreate(['page_key' => 'contact'], [
            'title' => 'Contact AvianEdu',
            'body' => 'Talk to our team about study materials, mock papers, test series, or institutional learning resources.',
        ])->update($data);

        return back()->with('success', 'Contact page updated.');
    }

    public function enquiries()
    {
        return view('admin.enquiries', [
            'enquiries' => Enquiry::where('page_key', 'contact')->latest()->paginate(20),
        ]);
    }

    public function closeEnquiry(Request $request, Enquiry $enquiry)
    {
        abort_unless($enquiry->page_key === 'contact', 404);
        abort_unless($enquiry->status !== 'closed', 409, 'This enquiry is already closed.');

        $data = $request->validate([
            'response_subject' => 'required|string|max:255',
            'response_message' => 'required|string|max:5000',
        ]);

        $enquiry->update(array_merge($data, [
            'status' => 'closed',
            'responded_at' => now(),
            'closed_at' => now(),
        ]));

        return back()->with('success', 'Reply saved and enquiry closed. Email delivery is not configured yet.');
    }

    private function websitePageData(string $key, array $fieldMap): object
    {
        $page = WebsitePage::firstOrCreate(['page_key' => $key]);
        $data = [];
        foreach ($fieldMap as $field => $column) {
            $data[$field] = $page->{$column};
        }

        return (object) $data;
    }

    private function saveWebsitePage(Request $request, string $key, array $fieldMap, array $rules, string $message)
    {
        $validated = $request->validate($rules);
        $page = WebsitePage::firstOrCreate(['page_key' => $key]);
        foreach ($fieldMap as $field => $column) {
            if (array_key_exists($field, $validated)) {
                $page->{$column} = $validated[$field];
            }
        }
        $page->save();

        return back()->with('success', $message);
    }
}
