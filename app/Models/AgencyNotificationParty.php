<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencyNotificationParty extends Model
{
    protected $table = 'b0664_party';

    protected $fillable = ['account_name', 'contact_name', 'owner_name', 'priority_band', 'window_end', 'external_ref'];

    protected $casts = ['window_end' => 'datetime'];
}
