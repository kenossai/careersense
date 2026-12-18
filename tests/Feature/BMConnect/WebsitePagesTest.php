<?php

namespace Tests\Feature\BMConnect;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class WebsitePagesTest extends TestCase
{
    /**
     * @return array<string, array{string, string}>
     */
    public static function pages(): array
    {
        return [
            'home' => ['bmconnect.home', 'Building Brotherhood Without Borders'],
            'about' => ['bmconnect.about', 'Building a Brotherhood Without Borders'],
            'community' => ['bmconnect.community', 'Men From Every Stage of Life and Career'],
            'programs' => ['bmconnect.programs', 'Rise Mentorship Network'],
            'opportunity exchange' => ['bmconnect.opportunity-exchange', 'Relationships That Become Real Outcomes'],
            'impact' => ['bmconnect.impact', 'Economic Empowerment'],
            'stories' => ['bmconnect.stories', 'Real Connections. Real Impact.'],
            'get involved' => ['bmconnect.get-involved', 'Sponsors &amp; Community Partners'],
            'resources' => ['bmconnect.resources', 'Career Hub'],
            'team' => ['bmconnect.team', 'Lanre Fagbayi'],
            'contact' => ['bmconnect.contact', 'Send Message'],
        ];
    }

    #[DataProvider('pages')]
    public function test_each_page_renders_its_content(string $routeName, string $expectedText): void
    {
        $this->get(route($routeName))
            ->assertOk()
            ->assertSee($expectedText, false)
            ->assertSee(config('bmconnect.name'));
    }

    public function test_team_page_does_not_invent_director_names(): void
    {
        $this->get(route('bmconnect.team'))
            ->assertOk()
            ->assertSee('Director, Community Engagement')
            ->assertDontSee('[Name]');
    }

    public function test_it_does_not_replace_the_career_sense_routes(): void
    {
        $this->assertSame(url('/careersense'), route('careersense.home'));
        $this->assertSame(url('/bmconnect'), route('bmconnect.home'));
    }
}
