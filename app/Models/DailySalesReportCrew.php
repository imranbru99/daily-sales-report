<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailySalesReportCrew extends Model
{
    protected $table = 'b0013_crew';

    protected $fillable = ['crew_name', 'role_title', 'phone_no', 'active_crew', 'skill_name', 'crew_note'];

    protected $casts = ['active_crew' => 'boolean'];
}
