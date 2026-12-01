<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    protected $fillable = ['job_id', 'full_name', 'email', 'phone', 'portfolio_url', 'message', 'cv_path', 'cv_original_name', 'cv_mime', 'cv_size', 'status', 'locale', 'consent_at', 'ip', 'notes'];

    protected function casts(): array
    {
        return [
            'status' => \App\Enums\ApplicationStatus::class,
            'consent_at' => 'datetime',
        ];
    }

    public function job(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(JobPosting::class, 'job_id');
    }
}
