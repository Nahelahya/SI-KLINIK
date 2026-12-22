<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class Transaction extends Model
{
    public const TUNAI = 'Tunai';

    public const TRANSFER = 'Transfer';

    public const QRIS = 'QRIS';

    public const LUNAS = 'Lunas';

    protected $table = 'transactions';

    protected $primaryKey = 'transaction_id';

    protected $fillable = [
        'transaction_number',
        'visit_id',
        'user_id',
        'transaction_date',
        'total',
        'amount_paid',
        'change_amount',
        'payment_method',
        'payment_status',
    ];

    protected function casts(): array
    {
        return [
            'transaction_date' => 'date',
            'total' => 'float',
            'amount_paid' => 'float',
            'change_amount' => 'float',
        ];
    }

    public static function generateNumber(): string
    {
        return DB::transaction(function (): string {
            $last = static::query()
                ->where('transaction_number', 'like', 'TR-%')
                ->lockForUpdate()
                ->orderByDesc('transaction_number')
                ->value('transaction_number');

            $next = $last !== null ? ((int) substr($last, 3) + 1) : 1;

            return 'TR-'.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
        }, 3);
    }

    /**
     * Simpan pembayaran, rincian tagihan, kurangi stok obat, dan tandai kunjungan lunas.
     *
     * @throws ValidationException
     */
    public static function prosesPembayaran(Visit $visit, User $cashier, string $paymentMethod, float $amountPaid): self
    {
        return DB::transaction(function () use ($visit, $cashier, $paymentMethod, $amountPaid): self {
            $lockedVisit = Visit::query()
                ->with(['service', 'prescription.details.medicine'])
                ->where('visit_id', $visit->visit_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedVisit->visit_status !== Visit::MENUNGGU_PEMBAYARAN || $lockedVisit->transaction !== null) {
                throw ValidationException::withMessages(['visit' => 'Kunjungan ini tidak menunggu pembayaran.']);
            }

            $items = $lockedVisit->billItems();
            $total = round((float) $items->sum('subtotal'), 2);

            if ($paymentMethod !== self::TUNAI) {
                $amountPaid = $total;
            }

            if ($amountPaid + 0.001 < $total) {
                throw ValidationException::withMessages([
                    'amount_paid' => 'Pembayaran kurang. Total tagihan Rp '.number_format($total, 0, ',', '.').'.',
                ]);
            }

            $medicines = [];
            foreach ($items as $item) {
                if ($item['item_type'] !== TransactionDetail::ITEM_MEDICINE) {
                    continue;
                }

                $medicine = Medicine::query()
                    ->where('medicine_id', $item['item_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($medicine->stock < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'stock' => 'Stok '.$medicine->medicine_name.' tidak mencukupi. Tersisa '.$medicine->stock.' '.$medicine->unit.'.',
                    ]);
                }

                $medicines[$medicine->medicine_id] = $medicine;
            }

            $transaction = static::create([
                'transaction_number' => static::generateNumber(),
                'visit_id' => $lockedVisit->visit_id,
                'user_id' => $cashier->user_id,
                'transaction_date' => now()->toDateString(),
                'total' => $total,
                'amount_paid' => round($amountPaid, 2),
                'change_amount' => round($amountPaid - $total, 2),
                'payment_method' => $paymentMethod,
                'payment_status' => self::LUNAS,
            ]);

            foreach ($items as $item) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->transaction_id,
                    'item_type' => $item['item_type'],
                    'item_id' => $item['item_id'],
                    'item_name' => $item['item_name'],
                    'unit' => $item['unit'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['subtotal'],
                ]);

                if ($item['item_type'] === TransactionDetail::ITEM_MEDICINE) {
                    $medicines[$item['item_id']]->decrement('stock', $item['quantity']);
                }
            }

            $lockedVisit->update(['visit_status' => Visit::LUNAS]);

            return $transaction;
        }, 3);
    }

    /** @return BelongsTo<Visit, $this> */
    public function visit(): BelongsTo
    {
        return $this->belongsTo(Visit::class, 'visit_id', 'visit_id');
    }

    /** @return BelongsTo<User, $this> */
    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    /** @return HasMany<TransactionDetail, $this> */
    public function details(): HasMany
    {
        return $this->hasMany(TransactionDetail::class, 'transaction_id', 'transaction_id');
    }
}
