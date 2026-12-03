<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalIntegrationCrew extends Model
{
    protected $table = 'b0636_crew';

    protected $fillable = ['role_title', 'shift_name', 'hourly_rate', 'station_name', 'overtime_ok', 'emergency_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'overtime_ok' => 'boolean'];
}
