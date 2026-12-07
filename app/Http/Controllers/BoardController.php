<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\History;

class BoardController extends Controller
{
    public function findAll(Request $request) {
        if(!$request->filled('search'))
            return Ticket::all();
        else {
            $search = $request->query('search');   // ko meklē

            return Ticket::where('title', 'like', "%{$search}%")->get();
        }
    }

    public function findOne(Ticket $ticket) {
        return $ticket;
    }

    public function createTicket(Request $request) {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'nullable|string|in:new,in_progress,done',
            'client_name' => 'required|string|max:255',
        ]);

        // kurš
        $data['user_id'] = $request->user()->id;
        $data['status'] = $data['status'] ?? 'new';
        // post
        $ticket = Ticket::create($data);
        // atb
        return response()->json($ticket, 201);

    }

    public function editTicket(Request $request, Ticket $ticket) {
        $data = $request->validate([
            'title' => 'sometimes|required|string|max:255', // sometimes -> pārbauda tikai, ja bija nosūtīts. ja jā, tad ir visie tie required utt.
            'description' => 'sometimes|required|string',
            'status' => 'sometimes|required|string|in:new,in_progress,done',
            'client_name' => 'sometimes|required|string|max:255',
        ]);

        $ticket->fill($data); // jaunās vērtības

        foreach ($ticket->getDirty() as $field => $newValue) { // jaunās, bet vēl nesaglābatas vērtības
            History::create([
                'ticket_id' => $ticket->id,
                'user_id'   => $request->user()->id, //kurš
                'field'     => $field, // kas
                'old_value' => $ticket->getOriginal($field), // pirms tam
                'new_value' => $newValue, // tgd
            ]);
        }

        // $ticket->update($data);
        $ticket->save(); // <--- jo bija $ticket->fill($data);, kas itkā saglabā, bet nenosūta

        return response()->json($ticket);
    }
}
