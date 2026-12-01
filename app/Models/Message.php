<?php

namespace App\Models;

use App\Enums\RequestType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['name', 'email', 'phone', 'request_type', 'body', 'work_id', 'locale', 'ip', 'read_at'])]
class Message extends Model
{
    protected function casts(): array
    {
        return [
            'request_type' => RequestType::class,
            'read_at' => 'datetime',
        ];
    }

    #[Scope]
    protected function unread(Builder $query): void
    {
        $query->whereNull('read_at');
    }

    public function work(): BelongsTo
    {
        return $this->belongsTo(Work::class);
    }

    public function markAsRead(): void
    {
        $this->read_at ??= now();
        $this->save();
    }
}
