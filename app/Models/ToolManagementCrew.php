<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ToolManagementCrew extends Model
{
    protected $table = 'b0203_crew';

    protected $fillable = ['role_title', 'hourly_rate', 'phone_no', 'station_name', 'skill_name', 'review_on'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'review_on' => 'date'];
}
