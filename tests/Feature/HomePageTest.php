<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_presents_mind_training_and_links_to_separate_pages(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('Focus better.')
            ->assertSee('Grow with confidence.')
            ->assertSee('Memory')
            ->assertSee('mind-visual-callout--focus', false)
            ->assertSee('mind-visual-callout--memory', false)
            ->assertSee('mind-visual-callout--growth', false)
            ->assertSee(asset('images/mind-training-focus.jpg'), false)
            ->assertSee(asset('images/blogs-memory-conversation.png'), false)
            ->assertSee(asset('images/blogs-growth-reflection.webp'), false)
            ->assertSee('Learn with a coach')
            ->assertSee('Explore our services')
            ->assertSee('Upcoming programs')
            ->assertSee('From the mind training blog')
            ->assertSee('Learner stories')
            ->assertSee('Participant reflections will appear here soon.')
            ->assertSee('Make space for a stronger, more focused you.')
            ->assertSee('Talk to us')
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
            ->assertSee('About Mind Training')
            ->assertSee('everyday excellence.')
            ->assertSee('Why we are here')
            ->assertSee('A clear')
            ->assertSee('value matrix')
            ->assertSee('Find a mind training path that feels right for you.')
            ->assertSee('Get in touch')
            ->assertSee('Think clearly. Learn with confidence. Keep growing.')
            ->assertSee('mind-training-cta-strip', false)
            ->assertSee(route('contact'), false);
    }

    public function test_testimonials_page_renders_story_themes_and_permission_led_reflections(): void
    {
        $response = $this->get(route('testimonials'));

        $response->assertOk()
            ->assertSee('Participant stories')
            ->assertSee('clarity, focus and progress.')
            ->assertSee('Featured reflections')
            ->assertSee('All reflections')
            ->assertSee('Coming soon')
            ->assertSee(asset('images/testimonials-warm-bg.jpg'), false)
            ->assertDontSee('src="'.asset('images/mind-training-focus.jpg').'"', false)
            ->assertDontSee('src="'.asset('images/testimonials-child-steps.jpe').'"', false)
            ->assertSee('data-testimonials-marquee', false)
            ->assertSee('Your next step could be the start of a new story.');
    }

    public function test_blogs_page_renders_featured_and_practical_articles(): void
    {
        $response = $this->get(route('blogs'));

        $response->assertOk()
            ->assertSee('Insights')
            ->assertSee('Practical ideas for')
            ->assertSee('focus, memory and learning.')
            ->assertSee('Topics we write about')
            ->assertSee('Ideas for clearer focus and')
            ->assertSee('More blogs coming soon')
            ->assertDontSee('src="'.asset('images/blogs-growth-reflection.webp').'"', false)
            ->assertSee('Turn a little insight into a daily practice.');
    }

    public function test_contact_page_renders_contact_options_form_and_starting_paths(): void
    {
        $response = $this->get(route('contact'));

        $response->assertOk()
            ->assertSee('Contact Mind Training')
            ->assertSee('clarity, focus and excellence.')
            ->assertSee('Ways to connect')
            ->assertSee('Send a message')
            ->assertSee('Send message')
            ->assertSee('maxlength="10"', false)
            ->assertSee('inputmode="numeric"', false)
            ->assertSee('pattern="[0-9]{10}"', false)
            ->assertSee('Every conversation can begin differently')
            ->assertSee(route('programs'), false);
    }

    public function test_gallery_page_renders_reusable_photo_cards(): void
    {
        $response = $this->get(route('gallery'));

        $response->assertOk()
            ->assertSee('Moments from')
            ->assertSee('sessions, workshops and practice.')
            ->assertSee(asset('images/gallery-hero.webp'), false)
            ->assertSee('gallery-hero__art', false)
            ->assertSee('Learning, growth and')
            ->assertSee('Gallery photos are coming soon.')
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
            ->assertSee('Think clearly. Learn with confidence. Keep growing.');
    }

    public static function pageRoutes(): array
    {
        return [
            'about' => [
                'about',
                'Training the mind for',
                'Find a mind training path that feels right for you.',
                'Get in touch',
                'contact',
            ],
            'testimonials' => [
                'testimonials',
                'Participant Stories',
                'Your next step could be the start of a new story.',
                'Explore programs',
                'programs',
            ],
            'blogs' => [
                'blogs',
                'Practical ideas for',
                'Turn a little insight into a daily practice.',
                'Explore programs',
                'programs',
            ],
            'gallery' => [
                'gallery',
                'Moments from',
                'Make room for a more intentional way to learn.',
                'Explore programs',
                'programs',
            ],
            'contact' => [
                'contact',
                'clarity, focus and excellence.',
                'Let’s find a good place to begin.',
                'Explore programs',
                'programs',
            ],
        ];
    }
}
