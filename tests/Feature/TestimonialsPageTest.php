<?php

namespace Tests\Feature;

use App\Models\Testimonial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TestimonialsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_testimonials_page_renders_warm_hero_shaped_cards_and_slider(): void
    {
        $response = $this->get(route('testimonials'));

        $response->assertOk()
            ->assertSee('Participant stories')
            ->assertSee('Real voices on')
            ->assertSee('voices-hero__art', false)
            ->assertSee(asset('images/testimonials-warm-bg.jpg'), false)
            ->assertSee('voice-card--soft', false)
            ->assertSee('voice-card--pill', false)
            ->assertSee('voice-card--ticket', false)
            ->assertSee('data-testimonials-marquee', false)
            ->assertSee('Coming soon')
            ->assertDontSee('src="'.asset('images/mind-training-focus.jpg').'"', false)
            ->assertDontSee('src="'.asset('images/testimonials-hero.webp').'"', false)
            ->assertDontSee('src="'.asset('images/testimonials-child-steps.jpe').'"', false);
    }

    public function test_published_testimonials_appear_in_featured_and_slider(): void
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

        $this->get(route('testimonials'))
            ->assertOk()
            ->assertSee('Riya Kapoor')
            ->assertSee('Focus felt easier after two weeks of practice.')
            ->assertSee('Arjun Desai')
            ->assertSee('Memory drills became part of my study evenings.')
            ->assertSee('data-testimonials-marquee', false)
            ->assertDontSee('Coming soon');
    }
}
