<?php

declare(strict_types=1);

namespace App\Models;

use Slenix\Database\Model;

class Categorie extends Model
{
    protected string $table = 'categories';
    protected string $primaryKey = 'id';
    protected array $fillable = ['name'];

    protected array $hidden = ['created_at', 'updated_at'];

    protected array $casts = [
        'id' => 'integer',
        'created_at' => 'datatime',
        'updated_at' => 'datatime'
    ];

    public function events() {
        return $this->hasMany(Event::class, 'category_id', 'id');
    }
}