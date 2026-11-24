<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BuyRequest extends Model
{
    protected $fillable = [ 'sell_request_id', 'buyer_id', 'message', 'status', ];
    public function buyer() {
        
    return $this->belongsTo(User::class, 'buyer_id'); 
    
    }
      public function sellRequest() {
        
    return $this->belongsTo(sellRequest::class, 'sell_request_id'); 
    
    }


}
