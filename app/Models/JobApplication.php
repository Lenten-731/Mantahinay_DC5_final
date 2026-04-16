<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobApplication extends Model
{
    public const STATUSES = [
        'wishlist',
        'applied',
        'interview',
        'offer',
        'rejected',
    ];

    public const WORK_SETUPS = [
        'remote',
        'hybrid',
        'onsite',
    ];

    protected $fillable = [
        'user_id',
        'company_id',
        'position',
        'status',
        'work_setup',
        'salary_expectation',
        'application_date',
        'job_url',
        'source',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'application_date' => 'date',
            'salary_expectation' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
