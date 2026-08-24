<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Itemgroup extends Model
{
    use HasFactory;
        protected $fillable = [
            'itemgroupname',
        ];
       
public function items()
{
    return $this->hasMany(Items::class, 'itemgroupno');
}
}
