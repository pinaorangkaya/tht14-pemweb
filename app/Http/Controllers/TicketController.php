<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TicketController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        
        // Admin lihat semua, User lihat miliknya sendiri
        if (auth()->user()->is_admin) {
            $tickets = Ticket::with(['user', 'category'])->latest()->get();
        } else {
            $tickets = Ticket::with('category')->where('user_id', auth()->id())->latest()->get();
        }

        return view('dashboard', compact('categories', 'tickets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'category_id' => 'required',
            'foto' => 'required|image|mimes:jpg,png|max:2048', // Validasi sesuai perintah
        ]);

        // Tantangan: Storage Facade & Symlink
        $path = $request->file('foto')->store('complaints', 'public');

        Ticket::create([
            'user_id' => auth()->id(),
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'location' => $request->location,
            'image_path' => $path,
            'status' => 'pending', // Default status
        ]);

        return back()->with('success', 'Laporan berhasil terkirim!');
    }

    // Fungsi khusus Admin untuk ganti status
    public function updateStatus(Request $request, Ticket $ticket)
    {
        if (!auth()->user()->is_admin) {
            abort(403);
        }

        $ticket->update(['status' => $request->status]);
        return back()->with('success', 'Status berhasil diperbarui!');
    }
}