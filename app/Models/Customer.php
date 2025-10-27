<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $primaryKey = 'CustID'; 
    public $incrementing = false; 
    public $timestamps = false;
    protected $fillable = ['CustID', 'Name', 'Address', 'PhoneNo'];
    
}
