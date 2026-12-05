<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    protected $fillable = [
        'user_id',
        'room_id',
        'rating',
        'comment'
    ];

    protected $casts = [
        'start_datetime' => 'datetime'
    ];

    public const STATUS_LABELS = [
        'new' => 'Новая',
        'set' => 'Мероприятие назначено',
        'end' => 'Мероприятие завершено',
    ];

    public const PAYMENT_LABELS = [
        'credit'  => 'Банковская карта',
        'transfer'=> 'Перевод',
        'cash'    => 'Наличные',
    ];

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function getPaymentLabelAttribute(): string
    {
        return self::PAYMENT_LABELS[$this->payment_method] ?? $this->payment_method;
    }

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }

    public function room(): BelongsTo {
        return $this->belongsTo(Room::class);
    }
    
    
}
