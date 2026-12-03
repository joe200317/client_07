<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_presents_anita_content_and_links_to_separate_pages(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('Discover Your')
            ->assertSee('Unique Power')
            ->assertSee('Mrs. Anita Anand Dhumal')
            ->assertSee('Explore Programs')
            ->assertSee('Book a Session')
            ->assertSee('Learn. Practise.')
            ->assertSee('Grow.')
            ->assertSee('Enquire About Sessions')
            ->assertSee('A Personal Journey.')
            ->assertSee('Your Unique Power Can')
            ->assertSee('Transform Your Life')
            ->assertSee('Experiences That')
            ->assertSee('Matter')
            ->assertSee(route('about'), false)
            ->assertSee(route('programs'), false)
            ->assertSee(route('testimonials'), false)
            ->assertSee(route('blogs'), false)
            ->assertSee(route('gallery'), false)
            ->assertSee(route('contact'), false);
    }

    public function test_about_page_renders_its_content_and_shared_footer(): void
    {
        $response = $this->get(route('about'));

        $response->assertOk()
            ->assertSee('About Mrs. Anita')
            ->assertSee('A Personal Journey.')
            ->assertSee('A Purpose to Help Others.')
            ->assertSee('Pabal, Maharashtra')
            ->assertSee('Your Unique Power Can')
            ->assertSee('Connect with Mrs. Anita to discuss your needs.')
            ->assertSee('Book a Session')
            ->assertSee('Understand yourself. Build better habits. Give your dreams a place in your life.')
            ->assertSee('mind-training-cta-strip', false)
            ->assertSee(route('contact'), false);
    }

    public function test_testimonials_page_renders_experience_themes_and_placeholders(): void
    {
        $response = $this->get(route('testimonials'));

        $response->assertOk()
            ->assertSee('Testimonials')
            ->assertSee('Experiences That')
            ->assertSee('Matter')
            ->assertSee('Featured experiences')
            ->assertSee('Coming soon')
            ->assertSee(asset('images/testimonials-warm-bg.jpg'), false)
            ->assertSee('data-testimonials-marquee', false)
            ->assertSee('Your next step could begin a new experience.');
    }

    public function test_blogs_page_renders_everyday_growth_content(): void
    {
        $response = $this->get(route('blogs'));

        $response->assertOk()
            ->assertSee('Blog')
            ->assertSee('Simple Lessons for')
            ->assertSee('Everyday Growth')
            ->assertSee('Suggested Topics')
            ->assertSee('How to Stop Putting Your Needs Last')
            ->assertSee('Turn a simple lesson into daily growth.');
    }

    public function test_contact_page_renders_enquiry_form_and_starting_paths(): void
    {
        $response = $this->get(route('contact'));

        $response->assertOk()
            ->assertSee('Take the')
            ->assertSee('First Step')
            ->assertSee('Enquiry Form')
            ->assertSee('Send Your Enquiry')
            ->assertSee('maxlength="10"', false)
            ->assertSee('inputmode="numeric"', false)
            ->assertSee('pattern="[0-9]{10}"', false)
            ->assertSee('Every enquiry can begin differently')
            ->assertSee(route('programs'), false);
    }

    public function test_gallery_page_renders_reusable_photo_cards(): void
    {
        $response = $this->get(route('gallery'));

        $response->assertOk()
            ->assertSee('Moments of Learning and')
            ->assertSee('Connection')
            ->assertSee(asset('images/gallery-hero.webp'), false)
            ->assertSee('gallery-hero__art', false)
            ->assertSee('Gallery photographs will appear here soon.')
            ->assertSee(route('programs'), false);
    }

    #[DataProvider('pageRoutes')]
    public function test_navigation_destination_renders_its_own_page(
        string $routeName,
        string $pageTitle,
        string $ctaTitle,
        string $ctaButtonText,
        string $ctaRoute,
    ): void {
        $response = $this->get(route($routeName));

        $response->assertOk()
            ->assertSee($pageTitle)
            ->assertSee($ctaTitle)
            ->assertSee($ctaButtonText)
            ->assertSee(route($ctaRoute), false)
            ->assertSee('mind-training-cta-chip--focus', false)
            ->assertSee('mind-training-cta-satellite--outer', false)
            ->assertSee('mind-training-cta-satellite--inner', false)
            ->assertSee('Understand yourself. Build better habits. Give your dreams a place in your life.');
    }

    public static function pageRoutes(): array
    {
        return [
            'about' => [
                'about',
                'A Personal Journey.',
                'Connect with Mrs. Anita to discuss your needs.',
                'Book a Session',
                'contact',
            ],
            'testimonials' => [
                'testimonials',
                'Experiences That',
                'Your next step could begin a new experience.',
                'Explore Programs',
                'programs',
            ],
            'blogs' => [
                'blogs',
                'Simple Lessons for',
                'Turn a simple lesson into daily growth.',
                'Explore Programs',
                'programs',
            ],
            'gallery' => [
                'gallery',
                'Moments of Learning and',
                'Connect after a moment of inspiration.',
                'Send Your Enquiry',
                'contact',
            ],
            'contact' => [
                'contact',
                'First Step',
                'Understand yourself. Build better habits.',
                'Explore Programs',
                'programs',
            ],
        ];
    }
}
