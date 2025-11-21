<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Report extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'organization_id', 'reference_number', 'survivor_name', 'survivor_phone',
        'survivor_email', 'survivor_age', 'survivor_gender', 'abuse_type',
        'incident_description', 'incident_date', 'incident_location', 'ongoing',
        'perpetrator_name', 'perpetrator_details', 'relationship_to_survivor',
        'attachments', 'police_report_filed', 'police_report_number',
        'support_needed', 'immediate_danger', 'additional_notes',
        'status', 'priority', 'assigned_to', 'assigned_at',
        'anonymous', 'ip_address', 'consent_statement'
    ];

    protected $casts = [
        'incident_date' => 'date',
        'attachments' => 'array',
        'support_needed' => 'array',
        'ongoing' => 'boolean',
        'police_report_filed' => 'boolean',
        'immediate_danger' => 'boolean',
        'anonymous' => 'boolean',
        'assigned_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($report) {
            if (empty($report->reference_number)) {
                $report->reference_number = 'SR-' . strtoupper(Str::random(8));
            }
        });
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function caseNotes()
    {
        return $this->hasMany(CaseNote::class);
    }

    public function referrals()
    {
        return $this->hasMany(Referral::class);
    }

    public function scopeUrgent($query)
    {
        return $query->where('priority', 'urgent')
                    ->orWhere('immediate_danger', true);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
}
