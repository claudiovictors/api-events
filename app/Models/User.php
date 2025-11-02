<?php

declare(strict_types=1);

namespace App\Models;

use Slenix\Database\Model;
use Slenix\Database\HasMany;

class User extends Model
{
    protected string $table = 'users';
    protected string $primaryKey = 'id';
    protected array $fillable = ['full_name', 'email', 'password', 'birth_date'];

    protected array $hidden = ['password'];

    protected array $casts = [
        'id' => 'integer',
        'birth_date' => 'datatime',
        'created_at' => 'datatime',
        'updated_at' => 'datatime'
    ];

    /**
     * Define a relação um-para-muitos com eventos.
     * Um usuário pode criar muitos eventos.
     */
    public function events(): HasMany {
        return $this->hasMany(Event::class, 'user_id', 'id');
    }
}