<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

// represente la table products
class Product extends Model
{
    use SoftDeletes;
    protected $fillable = ["title","price"];
}
