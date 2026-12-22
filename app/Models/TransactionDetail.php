<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransactionDetail extends Model
{
    public const ITEM_SERVICE = 'service';

    public const ITEM_MEDICINE = 'medicine';

    protected $table = 'transaction_details';

    protected $primaryKey = 'detail_id';

    protected $fillable = [
        'transaction_id',
        'item_type',
        'item_id',
        'item_name',
        'unit',
        'price',
        'quantity',
        'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'float',
            'quantity' => 'integer',
            'subtotal' => 'float',
        ];
    }

    /** @return BelongsTo<Transaction, $this> */
    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class, 'transaction_id', 'transaction_id');
    }
}
