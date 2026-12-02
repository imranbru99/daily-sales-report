<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailySalesReportDiary extends Model
{
    protected $table = 'b0013_diary';

    protected $fillable = ['entry_title', 'happened_on', 'closed_flag', 'attachment_ref', 'cost_impact', 'public_flag'];

    protected $casts = ['happened_on' => 'date', 'closed_flag' => 'boolean', 'cost_impact' => 'decimal:2', 'public_flag' => 'boolean'];
}
