<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'name', 'company_name', 'email', 'phone', 'gst_number', 'status',
    ];

    public function projects()
    {
        return $this->hasMany(Project::class);
    }
}