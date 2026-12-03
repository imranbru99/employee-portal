<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeePortalCrew extends Model
{
    protected $table = 'b0968_crew';

    protected $fillable = ['crew_name', 'role_title', 'hours_week', 'active_crew', 'crew_note', 'emergency_name'];

    protected $casts = ['active_crew' => 'boolean'];
}
