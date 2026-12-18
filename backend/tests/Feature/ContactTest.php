<?php

namespace Tests\Feature;

use App\Mail\ContactInquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_page_shows_the_form(): void
    {
        $this->get('/contact')
            ->assertOk()
            ->assertSee('Send a message')
            ->assertSee('Partnerships');
    }

    public function test_contact_form_sends_an_email_to_the_configured_address(): void
    {
        Mail::fake();
        config(['content.contact.email' => 'team@example.com']);

        $this->from('/contact')
            ->post('/contact', [
                'name' => 'Amina',
                'email' => 'amina@example.com',
                'topic' => 'Partnerships',
                'message' => 'We would love to work with you on a series.',
            ])
            ->assertRedirect('/contact')
            ->assertSessionHas('status');

        Mail::assertSent(ContactInquiry::class, function (ContactInquiry $mail): bool {
            return $mail->hasTo('team@example.com')
                && $mail->inquiry['email'] === 'amina@example.com'
                && $mail->inquiry['topic'] === 'Partnerships';
        });
    }

    public function test_contact_form_rejects_invalid_input_and_the_honeypot(): void
    {
        Mail::fake();

        $this->from('/contact')
            ->post('/contact', [
                'name' => '',
                'email' => 'not-an-email',
                'topic' => 'Nope',
                'message' => 'short',
                'website' => 'https://spam.example',
            ])
            ->assertSessionHasErrors(['name', 'email', 'topic', 'message', 'website']);

        Mail::assertNothingSent();
    }
}
