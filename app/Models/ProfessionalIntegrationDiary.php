<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalIntegrationDiary extends Model
{
    protected $table = 'b0636_diary';

    protected $fillable = ['next_step', 'happened_on', 'happened_at', 'follow_up_on', 'entry_body', 'public_flag'];

    protected $casts = ['happened_on' => 'date', 'happened_at' => 'datetime', 'follow_up_on' => 'date', 'public_flag' => 'boolean'];
}
