<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Prescription extends Model
{
    protected $table = 'prescriptions';

    protected $primaryKey = 'prescription_id';

    protected $fillable = ['visit_id', 'doctor_id', 'prescription_date'];

    protected function casts(): array
    {
        return ['prescription_date' => 'date'];
    }

    /** @return BelongsTo<Visit, $this> */
    public function visit(): BelongsTo
    {
        return $this->belongsTo(Visit::class, 'visit_id', 'visit_id');
    }

    /** @return BelongsTo<Doctor, $this> */
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'doctor_id', 'doctor_id');
    }

    /** @return HasMany<PrescriptionDetail, $this> */
    public function details(): HasMany
    {
        return $this->hasMany(PrescriptionDetail::class, 'prescription_id', 'prescription_id');
    }
}
