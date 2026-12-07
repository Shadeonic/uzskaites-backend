<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
// Kādus laukus var aiztikt/iegut...
#[Fillable(['title', 'description', 'status', 'client_name', 'user_id'])]

class Ticket extends Model
{
    //
}
