<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function portal(Request $request)
    {
        $email = $request->input('email');
        $tickets = collect();

        if ($email) {
            $tickets = Ticket::with(['event', 'seat'])
                ->where('purchaser_email', $email)
                ->orderByRaw('COALESCE(issued_at, submitted_at, created_at) desc')
                ->get();
        }

        return view('users.portal', [
            'tickets' => $tickets,
            'email' => $email,
        ]);
    }
}
