<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Referral extends Model
{
    use HasFactory;

    protected $fillable = [
        'report_id', 'organization_name', 'service_type',
        'contact_person', 'contact_phone', 'contact_email',
        'status', 'notes', 'referred_at'
    ];

    protected $casts = [
        'referred_at' => 'datetime',
    ];

    public function report()
    {
        return $this->belongsTo(Report::class);
    }
}
