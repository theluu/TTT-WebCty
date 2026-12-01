<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CvDownloadController extends Controller
{
    public function __invoke(JobApplication $application): StreamedResponse
    {
        Gate::authorize('downloadCv', $application);
        abort_unless($application->cv_path && Storage::disk('private')->exists($application->cv_path), 404);

        Log::info('CV downloaded', ['application' => $application->id, 'user' => auth()->id()]);

        $name = str_replace(['"', '/', '\\'], '', $application->cv_original_name ?: 'cv.'.pathinfo($application->cv_path, PATHINFO_EXTENSION));

        return Storage::disk('private')->download($application->cv_path, $name, [
            'Content-Type' => $application->cv_mime ?: 'application/octet-stream',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
