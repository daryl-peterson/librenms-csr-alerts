<?php

namespace DRP\CsrAlerts;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

final class Outage extends Model
{
    protected $connection = OutageDatabase::CONNECTION;
    protected $table = 'csr_outages';
    protected $fillable = ['area', 'severity', 'message', 'starts_at', 'estimated_end'];
    protected $casts = [
        'starts_at' => 'datetime',
        'estimated_end' => 'datetime',
        'resolved_at' => 'datetime',
    ];

    public const TYPES = [
        'outage' => 'Outage',
        'degraded' => 'Degraded service',
        'maintenance' => 'Scheduled maintenance',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNull('resolved_at')->latest('updated_at')->orderByDesc('id');
    }
}
