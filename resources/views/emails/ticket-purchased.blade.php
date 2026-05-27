<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>Your Ticket</title>
    </head>
    <body style="font-family:ui-sans-serif,system-ui,sans-serif; background:#f8fafc; color:#0f172a; margin:0; padding:0;">
        <div style="width:min(640px,100%); margin:0 auto; padding:2rem; background:#ffffff; border-radius:1rem; border:1px solid #e2e8f0;">
            <h1 style="margin-top:0;">Your ticket is ready</h1>
            <p>Hi {{ $ticket->purchaser_name }},</p>
            <p>Thank you for your purchase. Your ticket for <strong>{{ $ticket->event->name }}</strong> has been issued.</p>
            <ul style="padding-left:1.25rem;">
                <li><strong>Event:</strong> {{ $ticket->event->name }}</li>
                <li><strong>Seat:</strong> {{ $ticket->seat->label }} (Row {{ $ticket->seat->row }}, Seat {{ $ticket->seat->number }})</li>
                <li><strong>Order code:</strong> {{ $ticket->ticket_code }}</li>
                <li><strong>Amount:</strong> {{ $ticket->amount_formatted }}</li>
            </ul>
            <p>Scan the QR code below at the venue entrance.</p>
            <div style="padding:1rem; background:#f1f5f9; border-radius:1rem; text-align:center; margin:1rem 0;">
                <img src="{{ route('tickets.qr', $ticket) }}" alt="Ticket QR code" style="max-width:260px; width:100%; border-radius:.75rem;" />
            </div>
            <p style="margin-bottom:0;">We look forward to seeing you at the event.</p>
        </div>
    </body>
</html>
