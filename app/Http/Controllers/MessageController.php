<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $messages = Message::orderBy('created_at', 'desc')->get();
        return view('messages.index', compact('messages'));
    }

    public function show(string $id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $message = Message::findOrFail($id);
        $message->update(['readed' => true]);

        return view('messages.show', compact('message'));
    }

    public function destroy(string $id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        Message::findOrFail($id)->delete();
        return redirect()->route('messages.index');
    }
}
