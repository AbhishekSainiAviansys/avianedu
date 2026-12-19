<?php

namespace Tests\Feature;

use App\Models\Content;
use App\Models\ContentPurchase;
use App\Models\ContentTracking;
use App\Models\Credential;
use App\Models\HomePage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ContentFlowTest extends TestCase
{
    use RefreshDatabase;

    private function content(array $overrides = []): Content
    {
        return Content::create(array_merge([
            'content_id' => 'MAT-'.uniqid(),
            'type' => 'material',
            'class_name' => 'Class 10',
            'subject_name' => 'Mathematics',
            'title' => 'Algebra Revision Notes',
            'description' => 'Chapter-wise revision notes.',
            'buy_status' => 'paid',
            'preview_page_html' => '<h2>Preview page</h2>',
            'complete_html' => '<h1>Complete book</h1>',
            'price' => 149,
            'status' => 'active',
        ], $overrides));
    }

    public function test_guest_is_sent_to_onboarding_when_opening_preview(): void
    {
        $content = $this->content();

        $this->get(route('content.preview', $content))
            ->assertRedirect(route('login'));
    }

    public function test_authenticated_preview_is_tracked_and_rendered(): void
    {
        $user = User::factory()->create();
        $content = $this->content();

        $this->actingAs($user)->get(route('content.preview', $content))
            ->assertOk()
            ->assertSee('Preview page', false);

        $this->assertDatabaseHas('content_tracking', [
            'user_id' => $user->id,
            'content_id' => $content->id,
            'event' => 'preview',
        ]);
    }

    public function test_catalog_filters_by_type_class_and_search(): void
    {
        $this->content(['type' => 'material', 'class_name' => 'Class 10', 'title' => 'Class 10 Maths']);
        $this->content(['type' => 'mock', 'class_name' => 'Class 12', 'title' => 'Physics Mock']);

        $this->get('/study-materials?class=Class+10&q=Maths')
            ->assertOk()
            ->assertSee('Class 10 Maths')
            ->assertDontSee('Physics Mock');
    }

    public function test_free_content_is_granted_and_downloaded_as_html(): void
    {
        $user = User::factory()->create();
        $content = $this->content(['buy_status' => 'free', 'price' => 0]);

        $this->actingAs($user)->get(route('content.buy', $content))
            ->assertRedirect(route('content.download', $content));

        $this->actingAs($user)->get(route('content.download', $content))
            ->assertOk()
            ->assertSee('Complete book', false)
            ->assertHeader('Content-Disposition', 'attachment; filename="'.$content->content_id.'.html"');

        $this->assertDatabaseHas('content_tracking', ['event' => 'buy', 'content_id' => $content->id]);
        $this->assertDatabaseHas('content_tracking', ['event' => 'download', 'content_id' => $content->id]);
    }

    public function test_paid_content_order_and_signature_verification_grant_access(): void
    {
        config(['services.razorpay.key_id' => 'rzp_test_key', 'services.razorpay.key_secret' => 'test-secret']);
        Http::fake(['https://api.razorpay.com/v1/orders' => Http::response(['id' => 'order_test_1', 'amount' => 14900, 'currency' => 'INR'], 200)]);

        $user = User::factory()->create();
        $content = $this->content();

        $this->actingAs($user)->postJson(route('content.order', $content))
            ->assertOk()
            ->assertJsonPath('order.id', 'order_test_1');

        $this->assertDatabaseHas('content_purchases', [
            'user_id' => $user->id,
            'content_id' => $content->id,
            'provider_order_id' => 'order_test_1',
            'status' => 'created',
        ]);

        $paymentId = 'pay_test_1';
        $signature = hash_hmac('sha256', 'order_test_1|'.$paymentId, 'test-secret');

        $this->actingAs($user)->post(route('content.payment.verify', $content), [
            'razorpay_order_id' => 'order_test_1',
            'razorpay_payment_id' => $paymentId,
            'razorpay_signature' => $signature,
        ])->assertRedirect(route('content.download', $content));

        $this->assertDatabaseHas('content_purchases', ['provider_payment_id' => $paymentId, 'status' => 'paid']);
        $this->actingAs($user)->get(route('content.download', $content))->assertOk()->assertSee('Complete book', false);
    }

    public function test_admin_can_create_catalog_content_with_metadata(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->post(route('admin.contents.store'), [
            'content_id' => 'MCK-001',
            'type' => 'mock',
            'class_name' => 'Class 10',
            'subject_name' => 'Science',
            'title' => 'Science Mock Paper Set',
            'description' => 'Five exam-ready papers.',
            'buy_status' => 'paid',
            'price' => 199,
            'rating' => 4.5,
            'status' => 'active',
            'preview_page_html' => '<p>Sample paper</p>',
            'complete_html' => '<h1>Full mock paper</h1>',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertDatabaseHas('contents', ['content_id' => 'MCK-001', 'type' => 'mock', 'rating' => 4.5]);
    }

    public function test_admin_can_login_and_save_content_details_and_images(): void
    {
        $admin = User::factory()->create(['is_admin' => true, 'password' => Hash::make('admin-pass')]);

        $this->post(route('admin.login.submit'), ['email' => $admin->email, 'password' => 'admin-pass'])
            ->assertRedirect(route('admin.dashboard'));

        $content = $this->content(['content_id' => 'IMG-001']);
        $this->actingAs($admin)->put(route('admin.contents.update', $content), [
            'content_id' => 'IMG-001', 'type' => 'material', 'class_name' => 'Class 8', 'subject_name' => 'Science',
            'title' => 'Science Book', 'description' => 'Updated', 'buy_status' => 'free', 'price' => 0,
            'rating' => 4, 'status' => 'active', 'preview_page_html' => '<p>Preview</p>', 'complete_html' => '<p>Full</p>',
            'details' => [['heading' => 'Chapters', 'value' => '12']],
            'images' => [['image_url' => '/img/science.png', 'alt_text' => 'Science cover', 'width' => 800, 'height' => 600]],
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertDatabaseHas('content_details', ['content_id' => $content->id, 'heading' => 'Chapters']);
        $this->assertDatabaseHas('content_images', ['content_id' => $content->id, 'image_url' => '/img/science.png']);
    }

    public function test_admin_can_hide_home_section_and_razorpay_uses_active_credential(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $page = HomePage::create(['title' => 'Home', 'html_content' => '<p>Fallback</p>', 'version' => 1, 'is_active' => true, 'created_by' => $admin->id]);

        $this->actingAs($admin)->post(route('admin.home-pages.sections.store', $page), [
            'section_key' => 'hero', 'title' => 'Hero', 'html_content' => '<h1>Hero</h1>', 'sort_order' => 1,
        ])->assertRedirect();

        $section = $page->sections()->first();
        $this->actingAs($admin)->post(route('admin.home-sections.toggle', $section))->assertRedirect();
        $this->assertDatabaseHas('home_page_sections', ['id' => $section->id, 'is_visible' => 0]);

        Credential::create(['title' => 'razorpay api test mode', 'public' => 'rzp_test_from_db', 'private' => 'secret-from-db', 'status' => 'Active']);
        config(['services.razorpay.key_id' => null, 'services.razorpay.key_secret' => null]);
        $this->assertSame('rzp_test_from_db', app(\App\Services\RazorpayService::class)->keyId());
    }
}
