<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'package_id',
        'amount',
        'status',
        'transaction_id',
        'device_mac',
        'phone_number',
        'mpesa_receipt',
        'checkout_request_id',
    ];

    public function package()
    {
        return $this->belongsTo(Package::class);
    }
}
