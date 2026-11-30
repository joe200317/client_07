<?php

namespace Tests\Feature;

use App\Models\Program;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProgramsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_programs_page_presents_training_options_and_coming_soon_when_empty(): void
    {
        $response = $this->get(route('programs'));

        $response->assertOk()
            ->assertSee('Training formats for')
            ->assertSee('focus, clarity and excellence.')
            ->assertSee(asset('images/program-hero.jpg'), false)
            ->assertSee('programs-hero__art', false)
            ->assertSee('Practical skills for')
            ->assertSee('Memory improvement')
            ->assertSee('Concentration &amp; focus', false)
            ->assertSee('Learning &amp; study methods', false)
            ->assertSee('Mind development')
            ->assertSee('Confidence &amp; growth', false)
            ->assertSee('Habits &amp; improvement', false)
            ->assertSee('Training approach')
            ->assertSee('Available programs')
            ->assertSee('Upcoming programs')
            ->assertDontSee('Mind Trainer 1-on-1 Seminar')
            ->assertDontSee('programs-hero-callout--focus', false)
            ->assertDontSee('src="'.asset('images/blogs-growth-reflection.webp').'"', false)
            ->assertDontSee('src="'.asset('images/blogs-memory-conversation.png').'"', false)
            ->assertDontSee('src="'.asset('images/meditate-hero.avif').'"', false)
            ->assertDontSee('src="'.asset('images/mind-training-focus.jpg').'"', false)
            ->assertSee(route('contact'), false)
            ->assertSee('<img class="brand-icon"', false)
            ->assertSee('<img class="footer-brand-icon"', false)
            ->assertSee('<link rel="icon" type="image/png"', false)
            ->assertSee(asset('images/mind-training-lotus-mark.png'), false)
            ->assertSee('Think clearly. Learn with confidence. Keep growing.');
    }

    public function test_visible_programs_render_as_offer_cards(): void
    {
        Program::create([
            'category' => 'Mind Trainer',
            'type' => 'Group',
            'title' => 'Memory Methods',
            'slug' => 'memory-methods',
            'description' => 'Build stronger recall with practical tools.',
            'schedule_or_format' => 'Flexible format',
            'button_label' => 'Ask about this program',
            'button_link' => '/contact',
            'is_visible' => true,
            'display_order' => 1,
        ]);

        $this->get(route('programs'))
            ->assertOk()
            ->assertSee('Memory Methods')
            ->assertSee('Build stronger recall with practical tools.')
            ->assertSee('Ask about this program')
            ->assertSee('Upcoming programs');
    }
}
