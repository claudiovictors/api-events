<?php

declare(strict_types=1);

namespace App\Models;

use Slenix\Database\Model;
use Slenix\Database\BelongsTo;

class Event extends Model
{
    protected string $table = 'events';
    protected string $primaryKey = 'id';
    protected array $fillable = [
        'user_id', 'category_id',
        'title', 'description', 'location',
        'image', 'start_date', 'end_date'
    ];

    protected array $hidden = ['created_at', 'updated_at'];

    protected array $casts = [
        'id' => 'integer',
        'user_id' => 'integer',
        'category_id' => 'integer',
        'start_date' => 'datatime',
        'end_date' => 'datatime',
        'created_at' => 'datatime',
        'updated_at' => 'datatime'
    ];

    /**
     * Define a relação muitos-para-um com usuário.
     * Um evento pertence a um usuário.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Um evento pertence a UMA categoria
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Categorie::class, 'category_id', 'id');
    }
}