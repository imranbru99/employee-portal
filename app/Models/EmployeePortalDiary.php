<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeePortalDiary extends Model
{
    protected $table = 'b0968_diary';

    protected $fillable = ['entry_title', 'happened_at', 'owner_name', 'follow_up_on', 'severity', 'next_step'];

    protected $casts = ['happened_at' => 'datetime', 'follow_up_on' => 'date'];
}
