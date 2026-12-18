<?php

namespace Tests\Feature\BMConnect;

use App\Mail\BMConnect\ContactInquiryReceived;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    /**
     * @param  array<string, string|null>  $overrides
     * @return array<string, string|null>
     */
    private function validInquiry(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Chidi Okafor',
            'email' => 'chidi@example.com',
            'phone' => '416-555-0142',
            'interest' => 'Find a mentor',
            'message' => 'I am a recent graduate and would like to be matched with a mentor.',
        ], $overrides);
    }

    public function test_a_valid_inquiry_is_emailed_to_the_black_men_connect_inbox(): void
    {
        Mail::fake();
        config(['bmconnect.contact.inbox' => 'inbox@bmconnect.test']);

        $this->post(route('bmconnect.contact.store'), $this->validInquiry())
            ->assertRedirect(route('bmconnect.contact').'#contact-form')
            ->assertSessionHas('status');

        Mail::assertSent(ContactInquiryReceived::class, function (ContactInquiryReceived $mail): bool {
            return $mail->hasTo('inbox@bmconnect.test')
                && $mail->hasReplyTo('chidi@example.com')
                && $mail->inquiry['interest'] === 'Find a mentor';
        });
    }

    public function test_phone_number_is_optional(): void
    {
        Mail::fake();

        $this->post(route('bmconnect.contact.store'), $this->validInquiry(['phone' => null]))
            ->assertSessionHasNoErrors();

        Mail::assertSent(ContactInquiryReceived::class);
    }

    public function test_required_fields_are_validated(): void
    {
        Mail::fake();

        $this->post(route('bmconnect.contact.store'), [])
            ->assertSessionHasErrors(['name', 'email', 'interest', 'message']);

        Mail::assertNothingSent();
    }

    public function test_interest_must_be_one_of_the_listed_options(): void
    {
        Mail::fake();

        $this->post(route('bmconnect.contact.store'), $this->validInquiry(['interest' => 'Space travel']))
            ->assertSessionHasErrors('interest');

        Mail::assertNothingSent();
    }

    public function test_submissions_that_fill_the_honeypot_are_rejected(): void
    {
        Mail::fake();

        $this->post(route('bmconnect.contact.store'), $this->validInquiry(['website' => 'https://spam.example']))
            ->assertSessionHasErrors('website');

        Mail::assertNothingSent();
    }

    public function test_the_interest_query_preselects_a_matching_option(): void
    {
        $this->get(route('bmconnect.contact', ['interest' => 'Volunteer']))
            ->assertOk()
            ->assertSee('<option value="Volunteer" selected>', false);
    }

    public function test_an_unknown_interest_query_is_ignored(): void
    {
        $this->get(route('bmconnect.contact', ['interest' => 'Nonsense']))
            ->assertOk()
            ->assertDontSee('selected>', false);
    }
}
