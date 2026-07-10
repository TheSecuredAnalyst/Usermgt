<?php

namespace App\Models;

use App\Enums\VisitorStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Visitor extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'first_name',
        'last_name',
        'phone',
        'email',
        'address',
        'first_visit_date',
        'is_first_timer',
        'assigned_officer_id',
        'current_status',
        'status_locked_by_officer',
        'fota_interest',
        'notes',
        'created_by',
        'last_escalated_at',
    ];

    protected function casts(): array
    {
        return [
            'first_visit_date' => 'date',
            'is_first_timer' => 'boolean',
            'status_locked_by_officer' => 'boolean',
            'fota_interest' => 'boolean',
            'current_status' => VisitorStatus::class,
            'last_escalated_at' => 'datetime',
        ];
    }

    public function officer()
    {
        return $this->belongsTo(User::class, 'assigned_officer_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function outreachLogs()
    {
        return $this->hasMany(OutreachLog::class)->orderByDesc('attempt_date');
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class, 'auditable_id')
            ->where('auditable_type', static::class)
            ->orderByDesc('created_at');
    }

    public function scopeStatus(Builder $query, string $status): Builder
    {
        return $query->where('current_status', $status);
    }

    public function scopeAssignedTo(Builder $query, int $officerId): Builder
    {
        return $query->where('assigned_officer_id', $officerId);
    }

    public function scopeOverdueFollowUp(Builder $query): Builder
    {
        return $query->where('current_status', VisitorStatus::PendingFollowUp->value)
            ->where('updated_at', '<', now()->subDays(3));
    }

    public function scopeSearch(Builder $query, string $term): Builder
    {
        return $query->where(function (Builder $q) use ($term) {
            $q->where('first_name', 'like', "%{$term}%")
                ->orWhere('last_name', 'like', "%{$term}%")
                ->orWhere('phone', 'like', "%{$term}%")
                ->orWhere('current_status', 'like', "%{$term}%");
        });
    }
}
