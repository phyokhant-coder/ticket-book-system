<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Ticket;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::withCount(['seats', 'tickets'])->orderBy('starts_at')->get();

        return view('events.index', compact('events'));
    }

    public function show(Event $event)
    {
        $event->load('seats');
        $paymentMethods = Ticket::paymentMethodOptions();

        return view('events.show', compact('event', 'paymentMethods'));
    }
}
