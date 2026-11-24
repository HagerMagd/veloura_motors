<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SellRequest extends Model
{
    /** @use HasFactory<\Database\Factories\SellRequestFactory> */
    use HasFactory;
    protected $fillable = ['name','phone','status','message','car_name','model',
    'year','price','transmission','car_brand','maileage','fuel_type','user_id'];

    public function sellImages(){
        return $this->hasMany(SellRequestImages::class, 'sell_request_id');
    }
     public function user(){
        return $this->belongsTo(User::class,'user_id');
    }
    public function buyRequests()
{
    return $this->hasMany(BuyRequest::class);
}


}
