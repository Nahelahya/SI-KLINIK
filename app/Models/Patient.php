<?php

namespace App\Models;

use Database\Factories\PatientFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patient extends Model
{
    /** @use HasFactory<PatientFactory> */
    use HasFactory;

    protected $table = 'patients';

    protected $primaryKey = 'patient_id';

    protected $fillable = ['nik', 'name', 'birth_date', 'gender', 'address', 'phone'];

    protected function casts(): array
    {
        return ['birth_date' => 'date'];
    }

    /** @return HasMany<Visit, $this> */
    public function visits(): HasMany
    {
        return $this->hasMany(Visit::class, 'patient_id', 'patient_id');
    }
}
