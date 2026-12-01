<?php

namespace App\Http\Controllers\Forms;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubscribeRequest;
use App\Models\Subscriber;
use Illuminate\Http\RedirectResponse;

class SubscribeController extends Controller
{
    public function __invoke(SubscribeRequest $request): RedirectResponse
    {
        if (! $request->isSpam()) {
            $subscriber = Subscriber::firstOrNew(['email' => $request->validated('email')]);
            $subscriber->fill([
                'locale' => app()->getLocale(),
                'consent_at' => now(),
                'source' => 'blog',
                'ip' => $request->ip(),
                'unsubscribed_at' => null,
            ])->save();
        }

        // Same response whether new, existing or spam: no email enumeration.
        return back()->with('status', 'subscribed');
    }
}
