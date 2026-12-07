<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
// Kādus laukus var aiztikt/iegut...
#[Fillable(['user_id', 'ticket_id', 'field', 'old_value', 'new_value'])]

class History extends Model
{
    //
}
