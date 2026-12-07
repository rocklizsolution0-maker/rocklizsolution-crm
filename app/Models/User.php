<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'role',
        'workspace',
        'password',
        'is_online',
        'last_login_at',
        'last_logout_at',
        'total_logged_seconds',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_online' => 'boolean',
            'last_login_at' => 'datetime',
            'last_logout_at' => 'datetime',
            'total_logged_seconds' => 'integer',
        ];
    }

    public function assignedProjects()
    {
        return $this->hasMany(Project::class, 'assigned_to');
    }

    public function assignedTasks()
    {
        return $this->hasMany(Task::class, 'assigned_to');
    }

    public function tasks()
    {
        return $this->hasMany(Task::class, 'assigned_to');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function todayAttendance()
    {
        $todayIST = now()->timezone('Asia/Kolkata')->toDateString();
        return $this->hasOne(Attendance::class)->whereDate('date', $todayIST);
    }

    public function todayWfhRequest()
    {
        $todayIST = now()->timezone('Asia/Kolkata')->toDateString();
        return $this->hasOne(WfhRequest::class)->whereDate('date', $todayIST);
    }

    /**
     * Abhi tak ke total seconds (stored + agar abhi online hai to current live session seconds)
     */
    public function getLiveTotalSecondsAttribute(): int
    {
        $total = (int) ($this->total_logged_seconds ?? 0);

        if ($this->is_online && $this->last_login_at) {
            $total += max(0, now()->diffInSeconds($this->last_login_at));
        }

        return $total;
    }
}