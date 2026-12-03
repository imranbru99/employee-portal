<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeePortalParty extends Model
{
    protected $table = 'b0968_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'channel_name', 'window_start', 'condition_note'];

    protected $casts = ['window_start' => 'datetime'];
}
