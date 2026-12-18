<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Cv;
use App\Models\Experience;
use App\Models\Formation;
use App\Models\Competence;
use App\Models\Langue;
use App\Models\Interet;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function cv()
    {
        return $this->hasOne(Cv::class);
    }

    public function experiences()
    {
        return $this->hasMany(Experience::class);
    }

    public function formations()
{
    return $this->hasMany(Formation::class);
}

public function competences()
{
    return $this->hasMany(Competence::class);
}

public function langues()
{
    return $this->hasMany(Langue::class);
}

public function interets()
{
    return $this->hasMany(Interet::class);
}




}