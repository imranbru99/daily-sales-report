<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailySalesReportParty extends Model
{
    protected $table = 'b0013_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'lifetime_spend', 'owner_name', 'tax_amount'];

    protected $casts = ['lifetime_spend' => 'decimal:2', 'tax_amount' => 'decimal:2'];
}
