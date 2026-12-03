<?php

namespace Tests\Feature;

use App\Models\Program;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProgramsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_programs_page_presents_training_options_and_enquiry_when_empty(): void
    {
        $response = $this->get(route('programs'));

        $response->assertOk()
            ->assertSee('Learn. Practise.')
            ->assertSee('Grow.')
            ->assertSee(asset('images/program-hero.jpg'), false)
            ->assertSee('programs-hero__art', false)
            ->assertSee('Focus Areas')
            ->assertSee('Understanding thoughts and overthinking')
            ->assertSee('Building confidence and self-respect')
            ->assertSee('Setting goals and taking action')
            ->assertSee('Balancing personal needs and family duties')
            ->assertSee('Available sessions')
            ->assertSee('Enquire About Sessions')
            ->assertDontSee('Mind Trainer 1-on-1 Seminar')
            ->assertSee(route('contact'), false)
            ->assertSee('<img class="brand-icon"', false)
            ->assertSee('<img class="footer-brand-icon"', false)
            ->assertSee('<link rel="icon" type="image/png"', false)
            ->assertSee(asset('images/mind-training-lotus-mark.png'), false)
            ->assertSee('Understand yourself. Build better habits. Give your dreams a place in your life.');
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
            ->assertSee('Enquire About Sessions');
    }
}
