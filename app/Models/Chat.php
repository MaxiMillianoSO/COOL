<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    protected $table = 'chats'; // ← явно вказуємо назву таблиці, якщо не стандартна

    public $timestamps = false; // ← вимикаємо timestamps, якщо в таблиці немає created_at / updated_at

    protected $fillable = [
        'name',
        'type',
        'created_at',
        'creator_id'
    ];
}
