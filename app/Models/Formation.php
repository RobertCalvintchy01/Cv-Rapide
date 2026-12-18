<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Formation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'diplome',
        'etablissement',
        'lieu',
        'date_debut',
        'date_fin',
        'en_cours',
        'description',
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
        'en_cours' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
