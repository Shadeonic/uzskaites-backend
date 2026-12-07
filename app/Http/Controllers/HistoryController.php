<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\History;

class HistoryController extends Controller
{
    public function searchAll(Ticket $ticket) {
        return History::where('ticket_id', $ticket->id)->latest()->get(); // pie katra ticket ir tikai sava vēsture. sakuma jaunakie
    }
}
