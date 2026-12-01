<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// represente la table products
class Product extends Model
{
    protected $fillable = ["title","price"];
}
