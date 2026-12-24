<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebsitePageAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_each_website_content_page()
    {
        $this->actingAs($this->admin());

        foreach ([
            'admin.about-us', 'admin.services', 'admin.contact-us', 'admin.what-we-make',
            'admin.study-material-workbooks', 'admin.mock-papers-test-series',
            'admin.content-licensing', 'admin.assessment-consulting',
            'admin.terms-conditions', 'admin.privacy-policy', 'admin.return-policy',
            'admin.contact-page',
            'admin.enquiries',
        ] as $route) {
            $this->get(route($route))->assertOk();
        }
    }

    public function test_admin_can_create_and_update_website_page_content()
    {
        $this->actingAs($this->admin());

        $this->put(route('admin.update-services'), [
            'service_name' => 'School assessment suite',
            'service_description' => 'Curriculum-mapped workbooks and mock tests for Grades 6–12.',
        ])->assertRedirect();

        $this->assertDatabaseHas('website_pages', [
            'page_key' => 'services',
            'title' => 'School assessment suite',
            'body' => 'Curriculum-mapped workbooks and mock tests for Grades 6–12.',
        ]);

        $this->put(route('admin.update-services'), [
            'service_name' => 'Updated assessment suite',
            'service_description' => 'Updated product description.',
        ])->assertRedirect();

        $this->assertDatabaseHas('website_pages', [
            'page_key' => 'services',
            'title' => 'Updated assessment suite',
            'body' => 'Updated product description.',
        ]);
    }

    public function test_admin_page_and_update_routes_require_admin_authentication()
    {
        $this->get(route('admin.services'))->assertRedirect(route('admin.login'));
        $this->put(route('admin.update-services'), [
            'service_name' => 'Not allowed',
            'service_description' => 'Unauthenticated update.',
        ])->assertRedirect(route('admin.login'));
    }

    public function test_contact_page_uses_required_body_default_and_can_be_updated()
    {
        $this->actingAs($this->admin());

        $this->get(route('admin.contact-page'))->assertOk();
        $this->assertDatabaseHas('contact_pages', [
            'page_key' => 'contact',
            'body' => 'Talk to our team about study materials, mock papers, test series, or institutional learning resources. We are happy to help students, educators, and schools find the right resources.',
        ]);

        $this->put(route('admin.contact-page.update'), [
            'page_key' => 'contact',
            'title' => 'AvianEdu support',
            'body' => 'Contact our team about your learning resources order.',
            'email' => 'support@example.com',
            'phone' => '+91 12345 67890',
            'address' => 'New Delhi, India',
            'hours' => 'Weekdays, 9 am–5 pm IST',
        ])->assertRedirect();

        $this->assertDatabaseHas('contact_pages', [
            'page_key' => 'contact',
            'title' => 'AvianEdu support',
            'body' => 'Contact our team about your learning resources order.',
            'email' => 'support@example.com',
        ]);
    }

    public function test_public_contact_enquiry_is_listed_and_admin_can_save_reply_and_close_it()
    {
        $this->get(route('contact'))->assertOk();
        $this->post(route('contact.send'), [
            'name' => 'Priya Sharma',
            'email' => 'priya@example.com',
            'org' => 'North Star School',
            'phone' => '+91 90000 12345',
            'interest' => 'institution',
            'message' => 'Please share class 8 science workbooks and mock paper pricing.',
        ])->assertRedirect(route('contact'));

        $this->assertDatabaseHas('enquiries', [
            'page_key' => 'contact',
            'name' => 'Priya Sharma',
            'email' => 'priya@example.com',
            'organization' => 'North Star School',
            'status' => 'open',
        ]);

        $this->actingAs($this->admin());
        $enquiry = \App\Models\Enquiry::where('email', 'priya@example.com')->firstOrFail();
        $this->get(route('admin.enquiries'))->assertOk()
            ->assertSee('Priya Sharma')->assertSee('North Star School')
            ->assertSee('Send reply')
            ->assertSee('data-dialog-open="enquiry-view-'.$enquiry->id.'"', false)
            ->assertSee('data-dialog-open="enquiry-reply-'.$enquiry->id.'"', false);

        $this->put(route('admin.enquiries.close', $enquiry), [
            'response_subject' => 'Re: Class 8 science resources',
            'response_message' => 'We can share the workbook catalogue and current mock-test options.',
        ])->assertRedirect();

        $this->assertDatabaseHas('enquiries', [
            'id' => $enquiry->id,
            'status' => 'closed',
            'response_subject' => 'Re: Class 8 science resources',
            'response_message' => 'We can share the workbook catalogue and current mock-test options.',
        ]);

        $enquiry->refresh();
        $email = view('emails.enquiry-response', compact('enquiry'))->render();
        $this->assertStringContainsString('Thanks and regards', $email);
        $this->assertStringContainsString('Support Team', $email);
        $this->assertStringContainsString('<svg', $email);
    }

    public function test_contact_form_shows_clear_messages_for_missing_interest_and_short_message()
    {
        $this->from(route('contact'))->post(route('contact.send'), [
            'name' => 'Test',
            'email' => 'test@example.com',
            'org' => 'Aviansys',
            'phone' => '8630172681',
            'interest' => '',
            'message' => 'Testing',
        ])->assertRedirect(route('contact'))
            ->assertSessionHasErrors([
                'interest' => 'Please select who you are so we can route your enquiry.',
                'message' => 'Please enter a message with at least 10 characters.',
            ]);
    }

    private function admin(): User
    {
        return User::factory()->create([
            'is_admin' => true,
            'email_verified_at' => now(),
        ]);
    }
}
