<?php

namespace App\Http\Controllers\Forms;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactLeadRequest;
use App\Mail\NewContactLead;
use App\Models\ContactLead;
use App\Support\Notify;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactLeadController extends Controller
{
    public function __invoke(ContactLeadRequest $request): RedirectResponse
    {
        if ($request->isSpam()) {
            return back()->with('status', 'contact-sent');
        }

        $data = $request->validated();

        $lead = DB::transaction(fn () => ContactLead::create([
            ...collect($data)->except(['consent', 'utm', 'service_interest'])->all(),
            'service_interest' => ($data['service_interest'] ?? 'not_sure') === 'not_sure' ? null : $data['service_interest'],
            'utm' => array_filter($data['utm'] ?? []) ?: null,
            'status' => 'new',
            'locale' => app()->getLocale(),
            'consent_at' => now(),
            'ip' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 500),
        ]));

        if ($to = Notify::sales()) {
            Mail::to($to)->queue((new NewContactLead($lead))->afterCommit());
        } else {
            Log::warning('Contact lead saved but no sales notification email is configured.', ['lead' => $lead->id]);
        }

        return back()->with('status', 'contact-sent');
    }
}
