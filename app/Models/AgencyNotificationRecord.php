<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencyNotificationRecord extends Model
{
    protected $table = 'b0664_record';

    protected $fillable = ['matter_code', 'opened_on', 'hours_logged', 'matter_note', 'location_name', 'sequence_no'];

    protected $casts = ['opened_on' => 'date', 'hours_logged' => 'decimal:2'];
}
