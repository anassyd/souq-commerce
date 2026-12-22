<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    public const INITIATED = 'initiated';
    public const PENDING = 'pending';
    public const PAID = 'paid';
    public const FAILED = 'failed';

    protected $fillable = ['order_id', 'gateway', 'reference', 'amount', 'currency', 'status', 'payload'];

    protected function casts(): array
    {
        return ['amount' => 'integer', 'payload' => 'array'];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function isFinal(): bool
    {
        return in_array($this->status, [self::PAID, self::FAILED], true);
    }

    /** Merge extra data into the payload column. */
    public function remember(array $data): void
    {
        $this->payload = array_merge($this->payload ?? [], $data);
        $this->save();
    }
}
