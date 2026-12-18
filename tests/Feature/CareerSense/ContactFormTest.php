<?php

namespace Tests\Feature\CareerSense;

use App\Mail\CareerSense\ContactInquiryReceived;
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
            'name' => 'Ada Obi',
            'email' => 'ada@example.com',
            'phone' => '416-555-0199',
            'audience' => 'Newcomer',
            'interest' => 'Newcomer career support',
            'message' => 'I recently moved to Canada and would like help adapting my résumé.',
        ], $overrides);
    }

    public function test_a_valid_inquiry_is_emailed_to_the_career_sense_inbox(): void
    {
        Mail::fake();
        config(['careersense.contact.inbox' => 'inbox@careersense.test']);

        $this->post(route('careersense.contact.store'), $this->validInquiry())
            ->assertRedirect(route('careersense.contact').'#contact-form')
            ->assertSessionHas('status');

        Mail::assertSent(ContactInquiryReceived::class, function (ContactInquiryReceived $mail): bool {
            return $mail->hasTo('inbox@careersense.test')
                && $mail->hasReplyTo('ada@example.com')
                && $mail->inquiry['interest'] === 'Newcomer career support';
        });
    }

    public function test_phone_number_is_optional(): void
    {
        Mail::fake();

        $this->post(route('careersense.contact.store'), $this->validInquiry(['phone' => null]))
            ->assertSessionHasNoErrors();

        Mail::assertSent(ContactInquiryReceived::class, fn (ContactInquiryReceived $mail): bool => $mail->inquiry['phone'] === null);
    }

    public function test_required_fields_are_validated(): void
    {
        Mail::fake();

        $this->post(route('careersense.contact.store'), [])
            ->assertSessionHasErrors(['name', 'email', 'audience', 'interest', 'message']);

        Mail::assertNothingSent();
    }

    public function test_audience_and_interest_must_be_one_of_the_listed_options(): void
    {
        Mail::fake();

        $this->post(route('careersense.contact.store'), $this->validInquiry([
            'audience' => 'Astronaut',
            'interest' => 'Space travel',
        ]))->assertSessionHasErrors(['audience', 'interest']);

        Mail::assertNothingSent();
    }

    public function test_submissions_that_fill_the_honeypot_are_rejected(): void
    {
        Mail::fake();

        $this->post(route('careersense.contact.store'), $this->validInquiry(['website' => 'https://spam.example']))
            ->assertSessionHasErrors('website');

        Mail::assertNothingSent();
    }

    public function test_inquiry_email_contains_the_submitted_details(): void
    {
        $mail = new ContactInquiryReceived($this->validInquiry());

        $mail->assertHasSubject('New Career Sense inquiry: Newcomer career support');
        $mail->assertSeeInHtml('Ada Obi');
        $mail->assertSeeInHtml('Newcomer');
        $mail->assertSeeInText('I recently moved to Canada');
    }
}
