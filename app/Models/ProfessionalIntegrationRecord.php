<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalIntegrationRecord extends Model
{
    protected $table = 'b0636_record';

    protected $fillable = ['matter_code', 'opened_on', 'hours_logged', 'fee_amount', 'window_start', 'external_ref'];

    protected $casts = ['opened_on' => 'date', 'hours_logged' => 'decimal:2', 'fee_amount' => 'decimal:2', 'window_start' => 'datetime'];
}
