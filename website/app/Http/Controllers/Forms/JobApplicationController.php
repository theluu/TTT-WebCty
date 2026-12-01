<?php

namespace App\Http\Controllers\Forms;

use App\Http\Controllers\Controller;
use App\Http\Requests\JobApplicationRequest;
use App\Mail\NewJobApplication;
use App\Models\JobApplication;
use App\Support\Notify;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class JobApplicationController extends Controller
{
    public function __invoke(JobApplicationRequest $request): RedirectResponse
    {
        if ($request->isSpam()) {
            return back()->with('status', 'application-sent');
        }

        $data = $request->validated();
        $cv = [];

        if ($file = $request->file('cv')) {
            // Random name: the original name is untrusted and only kept as metadata.
            $path = $file->storeAs('cv/'.now()->format('Y/m'), Str::uuid().'.'.strtolower($file->getClientOriginalExtension()), 'private');
            $cv = [
                'cv_path' => $path,
                'cv_original_name' => mb_substr(basename($file->getClientOriginalName()), 0, 200),
                'cv_mime' => $file->getMimeType(),
                'cv_size' => $file->getSize(),
            ];
        }

        $application = JobApplication::create([
            'job_id' => $data['job_id'] ?? null,
            'full_name' => $data['full_name'],
            'email' => $data['email'],
            'portfolio_url' => $data['portfolio_url'] ?? null,
            ...$cv,
            'status' => 'new',
            'locale' => app()->getLocale(),
            'consent_at' => now(),
            'ip' => $request->ip(),
        ]);

        if ($to = Notify::hr()) {
            Mail::to($to)->queue((new NewJobApplication($application))->afterCommit());
        } else {
            Log::warning('Job application saved but no HR notification email is configured.', ['application' => $application->id]);
        }

        return back()->with('status', 'application-sent');
    }
}
