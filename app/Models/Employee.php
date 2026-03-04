<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = ['name', 'email', 'position', 'department', 'status'];

    public function requestItems()
    {
        return $this->hasMany(RequestItem::class);
    }
}
