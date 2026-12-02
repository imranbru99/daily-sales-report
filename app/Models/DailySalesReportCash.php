<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailySalesReportCash extends Model
{
    protected $table = 'b0013_cash';

    protected $fillable = ['money_title', 'payer_name', 'due_on', 'money_state', 'currency_code', 'approved_flag'];

    protected $casts = ['due_on' => 'date', 'approved_flag' => 'boolean'];
}
