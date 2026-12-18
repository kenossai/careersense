<?php

namespace Tests\Feature\CareerSense;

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
            'home' => ['careersense.home', 'Navigate Your Career with Clarity and Confidence'],
            'about' => ['careersense.about', 'Turning Potential into Opportunity'],
            'what we do' => ['careersense.what-we-do', 'Career Support Designed Around Your Journey'],
            'programs' => ['careersense.programs', 'Programs That Prepare, Connect, and Empower'],
            'impact' => ['careersense.impact', 'Building Careers and Strengthening Communities'],
            'leadership' => ['careersense.leadership', 'Lanre Marcaulay Fagbayi'],
            'get involved' => ['careersense.get-involved', 'Help Create Pathways to Career Success'],
            'contact' => ['careersense.contact', 'We Would Be Pleased to Hear from You'],
        ];
    }

    #[DataProvider('pages')]
    public function test_each_page_renders_its_content(string $routeName, string $expectedText): void
    {
        $this->get(route($routeName))
            ->assertOk()
            ->assertSee($expectedText)
            ->assertSee(config('careersense.tagline'));
    }

    public function test_root_url_redirects_to_the_career_sense_home_page(): void
    {
        $this->get('/')->assertRedirect(route('careersense.home'));
    }

    public function test_navigation_links_to_every_page(): void
    {
        $response = $this->get(route('careersense.home'));

        foreach (array_keys(self::pages()) as $page) {
            $response->assertSee(route(self::pages()[$page][0]), false);
        }
    }

    public function test_program_buttons_preselect_the_matching_area_of_interest(): void
    {
        $this->get(route('careersense.programs'))
            ->assertSee(e(route('careersense.contact', ['interest' => 'Graduate career support'])), false);

        $this->get(route('careersense.contact', ['interest' => 'Graduate career support']))
            ->assertSee('<option value="Graduate career support" selected', false);
    }

    public function test_unknown_interest_in_the_query_string_is_ignored(): void
    {
        $this->get(route('careersense.contact', ['interest' => 'Something else']))
            ->assertOk()
            ->assertSee('<option value="" disabled selected>Select an area of interest</option>', false);
    }
}
