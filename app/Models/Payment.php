<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['cv_id', 'order_id', 'gross_amount', 'status', 'snap_token'];
}