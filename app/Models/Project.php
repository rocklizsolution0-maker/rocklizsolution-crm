<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'workspace',
        'title',
        'client_id',
        'assigned_to',
        'stage',
        'status',
        'budget',
        'deadline',
        'credentials',
        'live_url',
        'repo_or_report_url',
        'tech_or_channels',
        'delivery_summary',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'completed_at' => 'date',
        ];
    }

    // Agar kahin Blade mein $project->name likha ho to automatically title dikhayega
    public function getNameAttribute()
    {
        return $this->title;
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function getPaidAmountAttribute()
    {
        if ($this->relationLoaded('payments')) {
            return $this->payments->where('status', 'Paid')->sum('total_amount');
        }

        return $this->payments()->where('status', 'Paid')->sum('total_amount');
    }

    public function getPendingAmountAttribute()
    {
        return max(0, $this->budget - $this->paid_amount);
    }
}