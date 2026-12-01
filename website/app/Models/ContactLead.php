<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactLead extends Model
{
    protected $fillable = ['full_name', 'email', 'company', 'country', 'service_interest', 'technologies', 'team_size', 'timeline', 'message', 'status', 'assigned_to', 'locale', 'source_page', 'utm', 'consent_at', 'ip', 'user_agent', 'notes'];

    protected function casts(): array
    {
        return [
            'status' => \App\Enums\LeadStatus::class,
            'technologies' => 'array',
            'utm' => 'array',
            'consent_at' => 'datetime',
        ];
    }

    public function assignee(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
