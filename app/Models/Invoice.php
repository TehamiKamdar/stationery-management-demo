<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;
    protected $fillable = [
        'sample_id',      // ← Yeh line add karo
        'pdf_path',       // Agar yeh bhi use kar rahe ho
        // aur koi aur fields jo create() mein daalte ho
    ];

    // Relationships (optional but recommended)
    public function sample()
    {
        return $this->belongsTo(Sample::class);
    }
}
