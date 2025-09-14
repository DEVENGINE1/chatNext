<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
class MessageControllers extends Controller
{
    //
     public function index() {
        return Message::with('user')->latest()->take(50)->get()->reverse();
    }

    public function store(Request $request) {
        $request->validate([
            'message' => 'required|string|max:500',
        ]);

        $message = $request->user()->messages()->create([
            'message' => $request->message
        ]);

        // broadcast new message
        broadcast(new \App\Events\MessageSent($message->load('user')))->toOthers();

        return $message;
    }
}
