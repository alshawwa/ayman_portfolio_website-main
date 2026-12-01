<?php

namespace Tests\Feature;

use App\Models\Message;
use App\Models\Profile;
use App\Notifications\NewMessage;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(ContentSeeder::class);
        Profile::first()->update(['email' => 'ayman@example.com']);
        Notification::fake();
    }

    public function test_message_is_stored_and_owner_notified(): void
    {
        $this->post('/contact', [
            'name' => 'جمعية سنابل',
            'phone' => '+972 59 000 0000',
            'request_type' => 'photography',
            'body' => 'نحتاج تغطية لحفل تكريم.',
        ])->assertRedirect(url('/').'#contact')->assertSessionHas('contact_sent');

        $message = Message::sole();
        $this->assertSame('ar', $message->locale);
        $this->assertNull($message->read_at);

        Notification::assertSentTo(new AnonymousNotifiable, NewMessage::class,
            fn ($notification, $channels, $notifiable) => $notifiable->routes['mail'] === 'ayman@example.com');
    }

    public function test_email_or_phone_is_required(): void
    {
        $this->from('/en')->post('/en/contact', [
            'name' => 'Visitor',
            'request_type' => 'video',
            'body' => 'Hello',
        ])->assertRedirect(url('/en').'#contact')->assertSessionHasErrors(['email', 'phone'], errorBag: 'contact');

        $this->assertDatabaseCount('messages', 0);
    }

    public function test_honeypot_rejects_bots(): void
    {
        $this->post('/contact', [
            'name' => 'Bot',
            'email' => 'bot@example.com',
            'request_type' => 'other',
            'body' => 'spam',
            'website' => 'http://spam.test',
        ])->assertSessionHasErrors('website', errorBag: 'contact');

        $this->assertDatabaseCount('messages', 0);
    }
}
