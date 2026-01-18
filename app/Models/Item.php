<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;
    protected $table = "items";
    protected $fillable = ['name', 'model', 'price', 'quantity'];
    public function samples() { return $this->hasMany(Sample::class); }
    public function purchases() { return $this->hasMany(Purchase::class); }
}
