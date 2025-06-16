<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Message; // Assurez-vous d'avoir un modèle Message
use App\Models\User; // Si les messages sont liés aux utilisateurs

class MessageController extends Controller
{
    /**
     * Affiche la liste des messages de l'organisateur (boîte de réception).
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $organizerId = auth()->id();

        // Récupérer les messages pertinents pour l'organisateur.
        // Cela dépend de comment vous structurez vos messages (envoyés, reçus, notifications, etc.).
        // Pour cet exemple, nous supposons des messages reçus ou des conversations.
        $messages = Message::where('recipient_id', $organizerId) // Si l'organisateur est le destinataire
                           ->orWhere('sender_id', $organizerId) // Ou si l'organisateur est l'expéditeur
                           ->orderBy('created_at', 'desc')
                           ->paginate(10); // Pour la pagination

        return view('organizer.messages.index', compact('messages'));
    }

    /**
     * Affiche le formulaire pour créer un nouveau message.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        // Vous pouvez passer des destinataires potentiels ici, par exemple, les participants à vos événements.
        $participants = User::whereHas('tickets.event', function($query) {
                                $query->where('organizer_id', auth()->id());
                            })
                            ->distinct('users.id')
                            ->get(['users.id', 'users.first_name', 'users.last_name', 'users.email']);

        return view('organizer.messages.create', compact('participants'));
    }

    /**
     * Stocke un nouveau message envoyé par l'organisateur.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'recipient_id' => 'required|exists:users,id',
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        Message::create([
            'sender_id' => auth()->id(),
            'recipient_id' => $request->recipient_id,
            'subject' => $request->subject,
            'body' => $request->body,
            // Ajoutez d'autres champs comme 'read_at', 'type', etc. si nécessaire
        ]);

        return redirect()->route('organizer.messages.index')->with('success', 'Message envoyé avec succès !');
    }

    /**
     * Affiche un message spécifique.
     *
     * @param  \App\Models\Message  $message
     * @return \Illuminate\View\View
     */
    public function show(Message $message)
    {
        // Assurez-vous que l'organisateur a le droit de voir ce message
        if ($message->sender_id !== auth()->id() && $message->recipient_id !== auth()->id()) {
            abort(403, 'Accès non autorisé à ce message.');
        }

        // Marquer le message comme lu si l'organisateur en est le destinataire
        if ($message->recipient_id === auth()->id() && is_null($message->read_at)) {
            $message->update(['read_at' => Carbon::now()]);
        }

        return view('organizer.messages.show', compact('message'));
    }

    // Vous pouvez ajouter des méthodes pour reply(), delete(), etc.
}
