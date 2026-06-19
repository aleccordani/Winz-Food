<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Produk;
use App\Models\Pesanan;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::all();
        return view('event.index', compact('events'));
    }

    public function create()
    {
        return view('event.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'tanggal' => 'required|date',
            'tanggal_berakhir' => 'required|date|after_or_equal:tanggal',
            'lokasi' => 'required|string|max:255',
        ]);

        Event::create($request->all());

        return redirect()->route('event.index')->with('success', 'Event berhasil ditambahkan.');
    }

    public function edit(Event $event)
    {
        return view('event.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'tanggal' => 'required|date',
            'tanggal_berakhir' => 'required|date|after_or_equal:tanggal',
            'lokasi' => 'required|string|max:255',
        ]);

        $event->update($request->all());

        return redirect()->route('event.index')->with('success', 'Event berhasil diperbarui.');
    }

    public function show($id)
    {
        $event = Event::findOrFail($id);

        // Ambil data pesanan yang tujuannya ke event ini
        $pesanans = Pesanan::with('produk')->where('event_id', $id)->get();

        return view('event.show', compact('event', 'pesanans'));
    }

}
