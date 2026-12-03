<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencyNotificationCrew extends Model
{
    protected $table = 'b0664_crew';

    protected $fillable = ['role_title', 'shift_name', 'station_name', 'skill_name', 'overtime_ok', 'language_name'];

    protected $casts = ['overtime_ok' => 'boolean'];
}
