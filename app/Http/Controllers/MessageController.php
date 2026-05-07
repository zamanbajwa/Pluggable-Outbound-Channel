<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Jobs\SendMessageJob;
use App\Http\Requests\StoreMessageRequest;
use App\Http\Resources\MessageResource;
use Illuminate\Support\Str;

class MessageController extends Controller
{

    public function index()
    {
        return MessageResource::collection(
            auth()->user()->messages()->latest()->get()
        );
    }

    public function store(StoreMessageRequest $request): MessageResource
    {
        $message = Message::create([
            'user_id' => auth()->id(),
            'recipient' => $request->recipient,
            'body' => $request->body,
            'idempotency_key' => Str::uuid(),
        ]);

        SendMessageJob::dispatch($message);

        return new MessageResource($message);
    }
}
