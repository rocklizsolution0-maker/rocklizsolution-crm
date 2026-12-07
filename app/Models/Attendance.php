<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'date',
        'clock_in',
        'clock_out',
        'status',
        'work_mode',
        'clock_in_ip',
        'note',
        'marked_by',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'clock_in' => 'datetime',
            'clock_out' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getWorkedDurationAttribute(): string
    {
        if (!$this->clock_in) {
            return '—';
        }

        $end = $this->clock_out ?? now();
        $seconds = max(0, $end->diffInSeconds($this->clock_in));
        $hrs = floor($seconds / 3600);
        $mins = floor(($seconds % 3600) / 60);

        return sprintf('%02dh %02dm', $hrs, $mins);
    }
}