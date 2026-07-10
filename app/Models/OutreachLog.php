<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OutreachLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'visitor_id',
        'officer_id',
        'attempt_type',
        'attempt_date',
        'connected',
        'fota_discussed',
        'visit_scheduled',
        'scheduled_visit_date',
        'sms_sent',
        'sms_content',
        'sms_provider_message_id',
        'visited',
        'conversation_summary',
        'spiritual_notes',
        'not_interested',
        'next_follow_up_date',
        'feedback_notes',
    ];

    protected function casts(): array
    {
        return [
            'attempt_date' => 'datetime',
            'connected' => 'boolean',
            'fota_discussed' => 'boolean',
            'visit_scheduled' => 'boolean',
            'scheduled_visit_date' => 'datetime',
            'sms_sent' => 'boolean',
            'visited' => 'boolean',
            'not_interested' => 'boolean',
            'next_follow_up_date' => 'date',
        ];
    }

    public function visitor()
    {
        return $this->belongsTo(Visitor::class);
    }

    public function officer()
    {
        return $this->belongsTo(User::class, 'officer_id');
    }
}
