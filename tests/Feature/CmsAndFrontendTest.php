<?php

namespace Tests\Feature;

use App\Models\Inquiry;
use App\Models\Page;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CmsAndFrontendTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_all_five_core_frontend_pages_and_individual_service_views_render(): void
    {
        $this->get('/')->assertOk()->assertSee('Smartnet Informatics');
        $this->get('/about')->assertOk()->assertSee('Our Mission');
        $this->get('/services')->assertOk()->assertSee('Enterprise Networking');
        $this->get('/gallery')->assertOk()->assertSee('Tier-3 Data Center');
        $this->get('/contact')->assertOk()->assertSee('Send Us an Inquiry');

        foreach (Service::active()->get() as $service) {
            $this->get(route('services.show', $service->slug))
                ->assertOk()
                ->assertSee($service->title);
        }
    }

    public function test_contact_inquiry_submission_saves_to_database(): void
    {
        $service = Service::first();

        $response = $this->post(route('contact.submit'), [
            'name' => 'Test Client',
            'email' => 'client@example.com',
            'phone' => '+91 9876500000',
            'company' => 'Acme Corp',
            'service_id' => $service->id,
            'subject' => 'Need Laravel Platform',
            'message' => 'Please share a quotation for our dynamic website and admin panel.',
        ]);

        $response->assertRedirect(route('contact'));
        $this->assertDatabaseHas('inquiries', [
            'email' => 'client@example.com',
            'service_id' => $service->id,
            'status' => 'new',
        ]);
    }

    public function test_admin_routes_require_admin_authentication(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/admin/services')->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_manage_header_footer_pages_services_images_and_inquiries(): void
    {
        Storage::fake('public');
        $admin = User::where('is_admin', true)->firstOrFail();

        $this->actingAs($admin);

        // Dashboard & CMS screens load
        $this->get(route('admin.dashboard'))->assertOk();
        $this->get(route('admin.pages.index'))->assertOk();
        $this->get(route('admin.services.index'))->assertOk();
        $this->get(route('admin.navigation.index'))->assertOk();
        $this->get(route('admin.gallery.index'))->assertOk();
        $this->get(route('admin.team.index'))->assertOk();
        $this->get(route('admin.testimonials.index'))->assertOk();
        $this->get(route('admin.inquiries.index'))->assertOk();
        $this->get(route('admin.settings.index', 'header'))->assertOk();
        $this->get(route('admin.settings.index', 'footer'))->assertOk();

        // Update Header & Footer Settings
        $this->put(route('admin.settings.update', 'header'), [
            'settings' => [
                'header_announcement_enabled' => '1',
                'header_announcement_text' => 'Updated Live Announcement Banner',
                'header_cta_text' => 'Book Demo Now',
                'header_cta_url' => '/contact',
                'header_sticky' => '1',
            ],
        ])->assertRedirect(route('admin.settings.index', 'header'));

        $this->put(route('admin.settings.update', 'footer'), [
            'settings' => [
                'footer_copyright' => '© 2026 Smartnet Informatics Custom Footer',
            ],
        ])->assertRedirect(route('admin.settings.index', 'footer'));

        // Add Header Navigation Link
        $this->post(route('admin.navigation.store'), [
            'location' => 'header',
            'label' => 'Portfolio',
            'url' => '/gallery',
            'sort_order' => 10,
            'is_active' => 1,
        ])->assertRedirect(route('admin.navigation.index'));

        $this->get('/')
            ->assertOk()
            ->assertSee('Updated Live Announcement Banner')
            ->assertSee('Book Demo Now')
            ->assertSee('Smartnet Informatics Custom Footer')
            ->assertSee('Portfolio');

        // Create New Dynamic Service with Custom Image & Individual View Content
        $fakeHero = UploadedFile::fake()->image('service-hero.png', 800, 500);
        $this->post(route('admin.services.store'), [
            'title' => 'AI Automation Consulting',
            'slug' => 'ai-automation-consulting',
            'category' => 'AI Solutions',
            'badge' => 'New',
            'icon' => 'cpu',
            'short_description' => 'Custom LLM agents and business process automation.',
            'overview_title' => 'Practical Enterprise AI',
            'overview_content' => 'Full lifecycle AI deployment.',
            'template_style' => 'immersive',
            'hero_image' => $fakeHero,
            'highlights' => [['label' => 'ROI', 'value' => '3x Faster']],
            'features' => [['title' => 'Document Extraction', 'description' => 'Automated invoice parsing.']],
            'process_steps' => [['step' => '01', 'title' => 'Audit', 'description' => 'Workflow review']],
            'faqs' => [['question' => 'Is data private?', 'answer' => 'Yes, VPC isolated.']],
            'is_active' => 1,
            'is_featured' => 1,
        ])->assertRedirect();

        $this->get('/services/ai-automation-consulting')
            ->assertOk()
            ->assertSee('AI Automation Consulting')
            ->assertSee('Practical Enterprise AI')
            ->assertSee('Document Extraction')
            ->assertSee('Is data private?');

        // Update Home Page Content
        $homePage = Page::forSlug('home');
        $this->put(route('admin.pages.update', $homePage), [
            'title' => 'Home',
            'hero_title' => 'Updated Home Hero Title From Admin',
            'hero_subtitle' => 'Updated subtitle',
        ])->assertRedirect();

        $this->get('/')->assertOk()->assertSee('Updated Home Hero Title From Admin');

        // Manage Inquiry
        $inquiry = Inquiry::first();
        $this->put(route('admin.inquiries.update', $inquiry), [
            'status' => 'replied',
            'admin_notes' => 'Sent proposal PDF.',
        ])->assertRedirect();

        $this->assertDatabaseHas('inquiries', [
            'id' => $inquiry->id,
            'status' => 'replied',
            'admin_notes' => 'Sent proposal PDF.',
        ]);
    }
}
