<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencyNotificationDiary extends Model
{
    protected $table = 'b0664_diary';

    protected $fillable = ['owner_name', 'follow_up_on', 'closed_flag', 'next_step', 'diary_note', 'happened_on'];

    protected $casts = ['follow_up_on' => 'date', 'closed_flag' => 'boolean', 'happened_on' => 'date'];
}
