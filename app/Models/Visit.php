<?php

namespace App\Models;

use Database\Factories\VisitFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class Visit extends Model
{
    /** @use HasFactory<VisitFactory> */
    use HasFactory;

    public const MENUNGGU_PEMERIKSAAN = 'Menunggu Pemeriksaan';

    public const MENUNGGU_PEMBAYARAN = 'Menunggu Pembayaran';

    public const LUNAS = 'Lunas';

    public const DIBATALKAN = 'Dibatalkan';

    protected $table = 'visits';

    protected $primaryKey = 'visit_id';

    protected $fillable = [
        'visit_number',
        'patient_id',
        'doctor_id',
        'service_id',
        'user_id',
        'visit_date',
        'visit_status',
    ];

    protected function casts(): array
    {
        return ['visit_date' => 'date'];
    }

    /** @return BelongsTo<Patient, $this> */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class, 'patient_id', 'patient_id');
    }

    /** @return BelongsTo<Doctor, $this> */
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'doctor_id', 'doctor_id');
    }

    /** @return BelongsTo<Service, $this> */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_id', 'service_id');
    }

    /** @return BelongsTo<User, $this> */
    public function registrar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    /** @return HasOne<Examination, $this> */
    public function examination(): HasOne
    {
        return $this->hasOne(Examination::class, 'visit_id', 'visit_id');
    }

    /** @return HasOne<Prescription, $this> */
    public function prescription(): HasOne
    {
        return $this->hasOne(Prescription::class, 'visit_id', 'visit_id');
    }

    /** @return HasOne<Transaction, $this> */
    public function transaction(): HasOne
    {
        return $this->hasOne(Transaction::class, 'visit_id', 'visit_id');
    }

    public static function generateNumber(Carbon $date): string
    {
        $prefix = 'KJ-'.$date->format('Ymd').'-';

        return DB::transaction(function () use ($prefix): string {
            $last = static::query()
                ->where('visit_number', 'like', $prefix.'%')
                ->lockForUpdate()
                ->orderByDesc('visit_number')
                ->value('visit_number');

            $next = $last !== null ? ((int) substr($last, strlen($prefix)) + 1) : 1;

            return $prefix.str_pad((string) $next, 3, '0', STR_PAD_LEFT);
        }, 3);
    }

    public function isEditable(): bool
    {
        if (! in_array($this->visit_status, [self::MENUNGGU_PEMERIKSAAN, self::MENUNGGU_PEMBAYARAN], true)) {
            return false;
        }

        return $this->relationLoaded('transaction')
            ? $this->transaction === null
            : ! $this->transaction()->exists();
    }

    /**
     * Rincian tagihan: layanan kunjungan + resep obat.
     *
     * @return Collection<int, array{item_type: string, item_id: int, item_name: string, unit: ?string, price: float, quantity: int, subtotal: float}>
     */
    public function billItems(): Collection
    {
        $service = $this->service;
        $items = collect();

        if ($service !== null) {
            $items->push([
                'item_type' => 'service',
                'item_id' => (int) $service->service_id,
                'item_name' => $service->service_name,
                'unit' => 'Layanan',
                'price' => (float) $service->price,
                'quantity' => 1,
                'subtotal' => round((float) $service->price, 2),
            ]);
        }

        foreach ($this->prescription?->details ?? [] as $detail) {
            $medicine = $detail->medicine;
            $price = (float) ($medicine?->price ?? 0);
            $items->push([
                'item_type' => 'medicine',
                'item_id' => (int) $detail->medicine_id,
                'item_name' => $medicine?->medicine_name ?? 'Obat',
                'unit' => $medicine?->unit,
                'price' => $price,
                'quantity' => (int) $detail->quantity,
                'subtotal' => round($price * (int) $detail->quantity, 2),
            ]);
        }

        return $items;
    }

    public function totalBill(): float
    {
        return round((float) $this->billItems()->sum('subtotal'), 2);
    }
}
