<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'invoice_number',
        'project_id',
        'milestone_title',
        'amount',
        'gst_amount',
        'total_amount',
        'payment_mode',
        'status',
        'paid_date',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'paid_date' => 'date',
        ];
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}