<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

#[Fillable(['name', 'email', 'password', 'weight_kg', 'height_cm', 'allergies'])]
#[Hidden(['password'])]
class User extends Authenticatable
{
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'allergies' => 'array',
            'height_cm' => 'float',
            'weight_kg' => 'float',
        ];
    }

    public function records(): HasMany
    {
        return $this->hasMany(MedicalRecord::class, 'patient_id')->orderByDesc('date')->orderByDesc('id');
    }

    public function tokens(): HasMany
    {
        return $this->hasMany(Token::class);
    }
}
