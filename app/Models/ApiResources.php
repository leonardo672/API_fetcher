<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApiResources extends Model
{
    // Поля, которые можно массово заполнять
    protected $fillable = [
        'endpoint',
        'http_status',
        'response',
        'fetched_at',
    ];

    // Автоматическое преобразование fetched_at в объект Carbon
    protected $casts = [
        'fetched_at' => 'datetime',
    ];

    /**
     * Helper: получить response как массив
     */
    public function responseArray()
    {
        return json_decode($this->response, true);
    }
}
