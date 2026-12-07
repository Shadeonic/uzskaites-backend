<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
// Kādus laukus var aiztikt/iegut...
#[Fillable(['text', 'user_id', 'ticket_id'])]

class Comment extends Model
{
    //
}
