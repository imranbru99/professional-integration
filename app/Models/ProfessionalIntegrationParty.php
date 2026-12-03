<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalIntegrationParty extends Model
{
    protected $table = 'b0636_party';

    protected $fillable = ['account_name', 'contact_name', 'reference_code', 'handler_name', 'tax_amount', 'balance_due'];

    protected $casts = ['tax_amount' => 'decimal:2', 'balance_due' => 'decimal:2'];
}
