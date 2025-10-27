<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerTTHDetail extends Model
{
   
    protected $table = 'customer_tth_details';
    protected $primaryKey = 'ID'; 
    public $timestamps = false;
    
    protected $fillable = ['tth_id','TTOTTPNo','Jenis','Qty','Unit'];
    
    public function tth()
{
    return $this->belongsTo(CustomerTTH::class, 'tth_id');
}
    public function getRouteKeyName()
    {
        return 'ID';
    }
    
}
