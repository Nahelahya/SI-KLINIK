<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Examination extends Model
{
    protected $table = 'examinations';

    protected $primaryKey = 'examination_id';

    protected $fillable = ['visit_id', 'complaint', 'diagnosis', 'examination_result', 'treatment'];

    /** @return BelongsTo<Visit, $this> */
    public function visit(): BelongsTo
    {
        return $this->belongsTo(Visit::class, 'visit_id', 'visit_id');
    }
}
