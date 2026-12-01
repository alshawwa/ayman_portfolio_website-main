<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Message;
use App\Models\Profile;
use App\Notifications\NewMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Notification;

class ContactController extends Controller
{
    public function __invoke(ContactRequest $request): RedirectResponse
    {
        $message = Message::create([
            ...$request->safe()->except('website'),
            'locale' => app()->getLocale(),
            'ip' => $request->ip(),
        ]);

        // The message is already saved in the dashboard; a mail failure must not lose it.
        if ($recipient = config('site.notify_email') ?: Profile::current()->email) {
            rescue(fn () => Notification::route('mail', $recipient)->notify(new NewMessage($message)));
        }

        return redirect(localized_route('home').'#contact')->with('contact_sent', true);
    }
}
