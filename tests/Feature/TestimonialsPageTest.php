<?php

namespace Tests\Feature;

use App\Models\Testimonial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TestimonialsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_testimonials_page_renders_warm_hero_and_static_placeholder_slider(): void
    {
        $response = $this->get(route('testimonials'));

        $response->assertOk()
            ->assertSee('Testimonials')
            ->assertSee('Experiences That')
            ->assertSee('voices-hero__art', false)
            ->assertSee(asset('images/testimonials-warm-bg.jpg'), false)
            ->assertSee('data-testimonials-marquee', false)
            ->assertSee('testimonials-marquee--static', false)
            ->assertDontSee('data-testimonials-marquee-animate', false)
            ->assertSee('Coming soon')
            ->assertDontSee('voices-featured', false)
            ->assertDontSee('voice-card--soft', false)
            ->assertDontSee('src="'.asset('images/mind-training-focus.jpg').'"', false)
            ->assertDontSee('src="'.asset('images/testimonials-hero.webp').'"', false)
            ->assertDontSee('src="'.asset('images/testimonials-child-steps.jpe').'"', false);
    }

    public function test_fewer_than_three_testimonials_stay_static_without_duplicates(): void
    {
        Testimonial::query()->create([
            'quote' => 'Focus felt easier after two weeks of practice.',
            'learner_name' => 'Riya Kapoor',
            'program_or_role' => 'Focus Foundations',
            'is_published' => true,
            'show_on_home' => false,
            'display_order' => 1,
        ]);

        Testimonial::query()->create([
            'quote' => 'Memory drills became part of my study evenings.',
            'learner_name' => 'Arjun Desai',
            'program_or_role' => 'Memory Skills',
            'is_published' => true,
            'show_on_home' => false,
            'display_order' => 2,
        ]);

        $html = $this->get(route('testimonials'))
            ->assertOk()
            ->assertSee('Riya Kapoor')
            ->assertSee('Focus felt easier after two weeks of practice.')
            ->assertSee('Arjun Desai')
            ->assertSee('Memory drills became part of my study evenings.')
            ->assertSee('testimonials-marquee--static', false)
            ->assertDontSee('data-testimonials-marquee-animate', false)
            ->assertDontSee('Coming soon')
            ->assertDontSee('voices-featured', false)
            ->getContent();

        $this->assertSame(1, substr_count($html, 'Riya Kapoor'));
        $this->assertSame(1, substr_count($html, 'Arjun Desai'));
    }

    public function test_three_or_more_testimonials_enable_slider_animation(): void
    {
        foreach ([
            ['Riya Kapoor', 'Focus felt easier after two weeks of practice.'],
            ['Arjun Desai', 'Memory drills became part of my study evenings.'],
            ['Meera Shah', 'Confidence grew with each small habit.'],
        ] as $index => [$name, $quote]) {
            Testimonial::query()->create([
                'quote' => $quote,
                'learner_name' => $name,
                'program_or_role' => 'Growth program',
                'is_published' => true,
                'show_on_home' => false,
                'display_order' => $index + 1,
            ]);
        }

        $html = $this->get(route('testimonials'))
            ->assertOk()
            ->assertSee('Riya Kapoor')
            ->assertSee('Arjun Desai')
            ->assertSee('Meera Shah')
            ->assertSee('data-testimonials-marquee-animate', false)
            ->assertDontSee('testimonials-marquee--static', false)
            ->assertSee('testimonials-marquee--fill', false)
            ->assertDontSee('Coming soon')
            ->getContent();

        // Seamless loop clone exists off-screen; each name appears once per group.
        $this->assertSame(2, substr_count($html, 'Riya Kapoor'));
        $this->assertSame(2, substr_count($html, 'Meera Shah'));
    }

    public function test_more_than_three_testimonials_use_flow_card_widths(): void
    {
        foreach (['Asha', 'Bina', 'Chetna', 'Diya'] as $index => $name) {
            Testimonial::query()->create([
                'quote' => "Story from {$name}.",
                'learner_name' => $name,
                'program_or_role' => 'Growth program',
                'is_published' => true,
                'show_on_home' => false,
                'display_order' => $index + 1,
            ]);
        }

        $this->get(route('testimonials'))
            ->assertOk()
            ->assertSee('testimonials-marquee--flow', false)
            ->assertDontSee('testimonials-marquee--fill', false)
            ->assertSee('data-testimonials-marquee-animate', false);
    }
}
