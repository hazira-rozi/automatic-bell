<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BellEvent extends Model
{
    protected $fillable = [
        'label',
        'day_of_week',
        'date_override',
        'time',
        'audio_path',
        'enabled',
        'fired_today'
    ];

    protected $casts = [
        'enabled' => 'boolean',
        'fired_today' => 'boolean',
    ];
}
