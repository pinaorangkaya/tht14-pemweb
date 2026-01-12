<?php

namespace App\Http\Controllers;

abstract class Controller
{
    public function index() {
        if (auth()->user()->is_admin) {
            $tickets = \App\Models\Ticket::all();
        } else {
            $tickets = \App\Models\Ticket::where('user_id', auth()->id())->get();
        }
        return view('tickets.index', compact('tickets'));
    }
}
