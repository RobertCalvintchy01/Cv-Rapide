<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;

class Cv extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'titre',
        'profession',
        'description',
        'photo',
        'ville',
        'telephone',
    ];

    /**
     * Un CV appartient à un utilisateur.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
