<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ScheduleProfile extends Model
{
    protected $fillable = [
        'specialist_id',
        'starts_on',
        'ends_on',
        'archived_at',
        'created_by_user_id',
    ];

    protected $casts = [
        'starts_on' => 'date:Y-m-d',
        'ends_on' => 'date:Y-m-d',
        'archived_at' => 'datetime',
    ];

    public function specialist(): BelongsTo
    {
        return $this->belongsTo(Specialist::class);
    }

    public function workDays(): HasMany
    {
        return $this->hasMany(WorkDay::class);
    }
}
