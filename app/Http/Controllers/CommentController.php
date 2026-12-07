<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\Comment;

class CommentController extends Controller
{
    public function findComments(Ticket $ticket) {
        return Comment::where('ticket_id', $ticket->id)->get(); // pie katra ticket ir tikai savi comments
    }

    public function createComments(Request $request, Ticket $ticket) {
        $data = $request->validate([
            'text' => 'required|string',
        ]);

        // kurš
        $data['user_id'] = $request->user()->id;
        $data['ticket_id'] = $ticket->id;
        // post
        $comment = Comment::create($data);
        // atb
        return response()->json($comment, 201);
    }
}
