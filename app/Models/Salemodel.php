<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Salemodel extends Model
{
    protected $table = 'sales';

    protected $fillable = ['user_id', 'customer_id', 'total' ,'qty'];

    // Define the relationship to the Customer model
    public function customer()
    {
        // A sale belongs to a customer via 'customer_id' 
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    // Define the relationship to the User model (the seller)
    public function user()
    {
        // A sale belongs to a user via 'user_id' 
        return $this->belongsTo(User::class, 'user_id');
    }
}


