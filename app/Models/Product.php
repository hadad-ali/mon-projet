<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

// represente la table products
class Product extends Model
{
    use SoftDeletes,HasFactory;
    protected $fillable = ["title","price"];
}
