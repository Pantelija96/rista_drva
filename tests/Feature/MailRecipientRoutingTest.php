<?php

namespace Tests\Feature;

use App\Mail\WorkflowMail;
use App\Models\User;
use Filament\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class MailRecipientRoutingTest extends TestCase
{
    use RefreshDatabase;

    public function test_global_recipient_redirects_mail_and_password_reset_and_removes_other_recipients(): void
    {
        config(['mail.default' => 'array', 'mail.to' => ['address' => 'inbox@example.test', 'name' => 'Site inbox']]);
        Mail::purge('array');
        Mail::to('guardian@example.test')->cc('cc@example.test')->bcc('bcc@example.test')->send(
            new WorkflowMail('Test verification', ['Local test only.'], 'https://example.test/sr/staratelj/pristup')
        );
        $user = User::create(['name' => 'Test', 'email' => 'admin@example.test', 'password' => 'test-password-12345']);
        $reset = new ResetPassword('test-token-not-a-real-reset');
        $reset->url = 'https://example.test/admin/password-reset/reset?token=test-token-not-real';
        $user->notify($reset);

        $messages = Mail::mailer('array')->getSymfonyTransport()->messages();
        $this->assertCount(2, $messages);
        foreach ($messages as $sent) {
            $message = $sent->getOriginalMessage();
            $this->assertSame(['inbox@example.test'], array_map(fn ($address) => $address->getAddress(), $message->getTo()));
            $this->assertSame([], $message->getCc());
            $this->assertSame([], $message->getBcc());
        }
    }

    public function test_without_override_normal_recipient_is_preserved(): void
    {
        config(['mail.default' => 'array', 'mail.to' => null]);
        Mail::purge('array');
        Mail::to('guardian@example.test')->send(new WorkflowMail('Test', ['Test only.']));
        $message = Mail::mailer('array')->getSymfonyTransport()->messages()->first()->getOriginalMessage();
        $this->assertSame('guardian@example.test', $message->getTo()[0]->getAddress());
    }
}
