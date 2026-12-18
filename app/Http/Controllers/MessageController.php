<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    /**
     * Enregistrer un nouveau message.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telephone' => 'required|string|max:30',
            'message' => 'required|string',
        ]);

        Message::create($validated);

        return back()->with('success', 'Votre message a été envoyé avec succès.');
    }

    /**
     * Afficher les messages dans l'administration.
     */
    public function index()
    {
        $messages = Message::latest()->get();

        return view('messages.index', compact('messages'));
    }

    /**
     * Marquer un message comme lu.
     */
    public function markAsRead(Message $message)
    {
        $message->update([
            'lu' => true,
        ]);

        return back()->with('success', 'Message marqué comme lu.');
    }

    /**
     * Supprimer un message.
     */
    public function destroy(Message $message)
    {
        $message->delete();

        return back()->with('success', 'Message supprimé avec succès.');
    }
}