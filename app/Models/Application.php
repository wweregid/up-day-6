<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Application extends Model
{
    public const STATUS_NEW = 'Новая';
    public const STATUS_IN_PROGRESS = 'Идет обучение';
    public const STATUS_DONE = 'Обучение завершено';

    public const PAYMENT_METHODS = ['Наличными', 'Переводом по номеру телефона'];

    protected $fillable = ['user_id', 'course_id', 'start_date', 'payment_method', 'status'];

    protected function casts(): array
    {
        return ['start_date' => 'date'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }
}
