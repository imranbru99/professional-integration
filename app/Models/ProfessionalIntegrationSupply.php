<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalIntegrationSupply extends Model
{
    protected $table = 'b0636_supply';

    protected $fillable = ['item_name', 'sku_code', 'last_cost', 'preferred', 'min_order', 'contract_until'];

    protected $casts = ['last_cost' => 'decimal:2', 'preferred' => 'boolean', 'contract_until' => 'date'];
}
