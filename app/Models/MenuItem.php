<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    protected $fillable = ['name', 'price', 'section_id'];

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function customers()
    {
        return $this->belongsToMany(Customer::class, 'carts', 'item_id', 'customer_id')->withPivot('quantity')->withTimestamps();
    }
}
