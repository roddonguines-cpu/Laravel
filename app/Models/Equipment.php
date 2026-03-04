<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    protected $fillable = ['name', 'category', 'serial_number', 'status'];

    public function requestItems()
    {
        return $this->hasMany(RequestItem::class);
    }
}
