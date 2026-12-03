<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ToolManagementParty extends Model
{
    protected $table = 'b0203_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'opened_on', 'location_name', 'sequence_no'];

    protected $casts = ['opened_on' => 'date'];
}
