<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerTTH extends Model
{
    protected $table = 'customer_tths';
    // protected $primaryKey = 'CustID';
    // protected $keyType = 'string';
    // public $incrementing = false;
    // public $timestamps = false;

    protected $fillable = [
        'TTHNo',
        'CustID',
        'DocDate',
        'SalesID',
        'TTOTTPNo',
    ];
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'CustID', 'CustID');
    }

    public function details()
    {
        return $this->hasMany(CustomerTTHDetail::class, 'TTHNo');
    }

    
    
}
