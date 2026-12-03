<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalIntegrationCash extends Model
{
    protected $table = 'b0636_cash';

    protected $fillable = ['payer_name', 'issued_on', 'due_on', 'net_amount', 'receipt_sent', 'late_fee'];

    protected $casts = ['issued_on' => 'date', 'due_on' => 'date', 'net_amount' => 'decimal:2', 'receipt_sent' => 'boolean', 'late_fee' => 'decimal:2'];
}
