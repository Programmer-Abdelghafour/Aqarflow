<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\PropertyStatus;
use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Property;
use App\Notifications\NewMessageReceived;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConversationController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $conversations = Conversation::query()
            ->where(fn ($query) => $query->where('buyer_id', $user->id)->orWhere('owner_id', $user->id))
            ->with(['property.images', 'buyer', 'owner', 'latestMessage'])
            ->orderByDesc('last_message_at')
            ->paginate(10);

        return view('dashboard.conversations.index', compact('conversations'));
    }

    public function show(Request $request, Conversation $conversation): View
    {
        $user = $request->user();

        abort_unless(
            $conversation->buyer_id === $user->id || $conversation->owner_id === $user->id,
            403
        );

        $conversation->messages()
            ->where('sender_id', '!=', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $conversation->load(['property.images', 'buyer', 'owner']);

        $messages = $conversation->messages()->with('sender')->get();

        return view('dashboard.conversations.show', [
            'conversation' => $conversation,
            'messages' => $messages,
            'other' => $conversation->otherParty($user),
        ]);
    }

    public function store(Request $request, Conversation $conversation): RedirectResponse
    {
        $user = $request->user();

        abort_unless(
            $conversation->buyer_id === $user->id || $conversation->owner_id === $user->id,
            403
        );

        $data = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $message = $conversation->messages()->create([
            'sender_id' => $user->id,
            'body' => $data['body'],
        ]);

        $conversation->update(['last_message_at' => now()]);

        $conversation->otherParty($user)->notify(
            new NewMessageReceived($message->load('sender'), $conversation->id)
        );

        return back();
    }

    public function start(Request $request, Property $property): RedirectResponse
    {
        $user = $request->user();

        abort_if($property->status === PropertyStatus::Draft && ! $user->isAdmin() && ! $property->isMine($user), 404);
        abort_if($property->user_id === $user->id, 403, 'You cannot message yourself about your own property.');

        $data = $request->validate([
            'body' => ['nullable', 'string', 'max:2000'],
        ]);

        $conversation = Conversation::query()->firstOrCreate([
            'property_id' => $property->id,
            'buyer_id' => $user->id,
            'owner_id' => $property->user_id,
        ], [
            'last_message_at' => now(),
        ]);

        if (filled($data['body'] ?? null)) {
            $message = $conversation->messages()->create([
                'sender_id' => $user->id,
                'body' => $data['body'],
            ]);

            $conversation->update(['last_message_at' => now()]);

            $conversation->owner->notify(
                new NewMessageReceived($message->load('sender'), $conversation->id)
            );
        }

        return redirect()
            ->route('dashboard.conversations.show', $conversation)
            ->with('success', __('Conversation started.'));
    }
}
