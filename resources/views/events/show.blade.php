@extends('layouts.app')

@section('content')
    <div class="card">
        <div style="display:flex; flex-wrap:wrap; gap:1.5rem; justify-content:space-between;">
            <div style="flex:1 1 320px;">
                <h2 style="margin:0 0 .5rem; font-size:1.75rem;">{{ $event->name }}</h2>
                <p class="text-muted" style="margin:0 0 1rem;">{{ $event->venue }} | {{ $event->starts_at?->format('M d, Y h:i A') ?? 'Date TBD' }}</p>
                <p style="margin:0 0 1rem;">{{ $event->description }}</p>
                <span class="badge">{{ '$'.number_format($event->ticket_price_cents / 100, 2) }} base price</span>
            </div>
            <a class="button button-primary" href="{{ route('events.index') }}">Back to events</a>
        </div>
    </div>

    <div style="display:grid; gap:1.5rem; margin-top:1.5rem; grid-template-columns: minmax(0, 1fr) 380px;">
        <section class="card">
            <h3 style="margin-top:0;">Choose your seats</h3>
            <div style="display:grid; gap:1rem; margin-top:1rem;">
                <div style="display:flex; gap:1rem; flex-wrap:wrap; margin-bottom:1rem;">
                    <span class="badge">{{ $event->seats->where('status', 'available')->count() }} available</span>
                    <span class="badge">{{ $event->seats->where('status', 'reserved')->count() }} reserved</span>
                    <span class="badge">{{ $event->seats->where('status', 'booked')->count() }} booked</span>
                </div>

                @foreach ($event->seats->groupBy('row') as $row => $seats)
                    <div>
                        <div style="display:flex; align-items:center; gap:.75rem; margin-bottom:.75rem;">
                            <span class="badge">Row {{ $row }}</span>
                        </div>
                        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(90px, 1fr)); gap:.75rem;">
                            @foreach ($seats as $seat)
                                <button
                                    type="button"
                                    class="seat-button {{ $seat->status }}"
                                    data-seat-id="{{ $seat->id }}"
                                    data-seat-label="{{ $seat->label }}"
                                    data-seat-price="{{ $seat->price_formatted }}"
                                    data-seat-price-cents="{{ $seat->price_cents }}"
                                    @if (! $seat->is_available) disabled @endif
                                >
                                    <span class="seat-button-label">{{ $seat->label }}</span>
                                    <span class="seat-button-price">{{ $seat->price_formatted }}</span>
                                    @if ($seat->status === 'reserved')
                                        <span class="seat-button-status">Reserved</span>
                                    @elseif ($seat->status === 'booked')
                                        <span class="seat-button-status">Booked</span>
                                    @endif
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <aside class="card">
            <h3 style="margin-top:0;">Upload payment proof</h3>
            <form method="POST" action="{{ route('tickets.store', $event) }}" enctype="multipart/form-data" style="display:grid; gap:1rem; margin-top:1rem;">
                @csrf
                <div id="seatSelections">
                    @foreach (old('seat_ids', []) as $seatId)
                        <input type="hidden" name="seat_ids[]" value="{{ $seatId }}">
                    @endforeach
                </div>

                <div>
                    <label for="purchaser_name" style="display:block; font-weight:600; margin-bottom:.5rem;">Name</label>
                    <input id="purchaser_name" name="purchaser_name" value="{{ old('purchaser_name') }}" required placeholder="Full name" style="width:100%; padding:.9rem; border:1px solid #cbd5e1; border-radius:.75rem;" />
                </div>
                <div>
                    <label for="purchaser_email" style="display:block; font-weight:600; margin-bottom:.5rem;">Email</label>
                    <input id="purchaser_email" type="email" name="purchaser_email" value="{{ old('purchaser_email') }}" required placeholder="you@example.com" style="width:100%; padding:.9rem; border:1px solid #cbd5e1; border-radius:.75rem;" />
                </div>

                <div>
                    <p style="display:block; font-weight:600; margin:0 0 .75rem;">Payment method</p>
                    <div style="display:grid; gap:.75rem;">
                        @foreach ($paymentMethods as $methodKey => $paymentMethod)
                            <label class="payment-method-card">
                                <input
                                    type="radio"
                                    name="payment_method"
                                    value="{{ $methodKey }}"
                                    @checked(old('payment_method', 'kpay') === $methodKey)
                                />
                                <div style="display:grid; gap:.75rem;">
                                    <div style="display:flex; justify-content:space-between; gap:1rem; align-items:flex-start;">
                                        <div>
                                            <strong>{{ $paymentMethod['label'] }}</strong>
                                            <div class="text-muted" style="margin-top:.25rem;">{{ $paymentMethod['account_name'] }}</div>
                                            <div class="text-muted">{{ $paymentMethod['account_number'] }}</div>
                                        </div>
                                        <img
                                            src="{{ route('payments.qr', $methodKey) }}"
                                            alt="{{ $paymentMethod['label'] }} QR"
                                            style="width:92px; height:92px; border-radius:.75rem; border:1px solid #e2e8f0; background:#fff;"
                                        />
                                    </div>
                                    <div class="text-muted" style="font-size:.92rem;">Scan this QR with {{ $paymentMethod['label'] }}, complete the payment, then upload the transaction screenshot below.</div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label for="payment_screenshot" style="display:block; font-weight:600; margin-bottom:.5rem;">Transaction screenshot</label>
                    <input id="payment_screenshot" type="file" name="payment_screenshot" accept=".jpg,.jpeg,.png,.webp,image/png,image/jpeg,image/webp" required style="width:100%; padding:.9rem; border:1px dashed #cbd5e1; border-radius:.75rem; background:#fff;" />
                    <p class="text-muted" style="margin:.5rem 0 0; font-size:.95rem;">Upload the screenshot after you finish payment in KPay, AYA Pay, or Wave Pay.</p>
                </div>

                <div style="padding:1rem; border-radius:1rem; background:#f8fafc; border:1px solid #e2e8f0;">
                    <p style="margin:0 0 .5rem; font-weight:700;">Selected seats</p>
                    <p id="selectedSeatCount" style="margin:0; color:#334155;">No seats selected yet.</p>
                    <div id="selectedSeatList" style="display:grid; gap:.5rem; margin-top:.75rem;"></div>
                    <p id="selectedSeatTotal" style="margin:.75rem 0 0; font-weight:700; color:#0f172a;">Total: $0.00</p>
                </div>

                <div style="padding:1rem; border-radius:1rem; background:#fff7ed; border:1px solid #fed7aa; color:#9a3412;">
                    Your seats will stay reserved until the admin reviews your screenshot. Tickets and QR passes are only issued after admin confirmation.
                </div>

                <button type="submit" class="button button-primary">Submit payment for review</button>
            </form>
        </aside>
    </div>

    <style>
        .seat-button {
            width:100%;
            padding:1rem;
            background:#ffffff;
            border:1px solid #cbd5e1;
            border-radius:1rem;
            text-align:left;
            cursor:pointer;
            transition:border-color .2s, transform .2s, background .2s;
        }
        .seat-button:hover:not(:disabled) {
            border-color:#ec4899;
            transform:translateY(-1px);
        }
        .seat-button.selected {
            background:#fb7185;
            color:#ffffff;
            border-color:#f43f5e;
        }
        .seat-button:disabled {
            cursor:not-allowed;
            opacity:.72;
        }
        .seat-button.reserved {
            background:#fff7ed;
        }
        .seat-button.booked {
            background:#f8fafc;
        }
        .seat-button-label {
            display:block;
            font-weight:700;
        }
        .seat-button-price {
            font-size:.9rem;
            color:#475569;
        }
        .seat-button.selected .seat-button-price {
            color:#ffe4e6;
        }
        .seat-button-status {
            display:block;
            margin-top:.25rem;
            color:#b45309;
        }
        .selected-seat-item {
            display:flex;
            justify-content:space-between;
            gap:1rem;
            color:#334155;
            font-size:.95rem;
        }
        .payment-method-card {
            display:block;
            padding:1rem;
            border:1px solid #e2e8f0;
            border-radius:1rem;
            background:#fff;
            cursor:pointer;
        }
        .payment-method-card:has(input:checked) {
            border-color:#ec4899;
            box-shadow:0 0 0 3px rgba(236, 72, 153, 0.12);
        }
        .payment-method-card input {
            margin-right:.6rem;
        }
    </style>

    <script>
        const seatButtons = document.querySelectorAll('.seat-button');
        const seatSelections = document.getElementById('seatSelections');
        const selectedSeatCount = document.getElementById('selectedSeatCount');
        const selectedSeatList = document.getElementById('selectedSeatList');
        const selectedSeatTotal = document.getElementById('selectedSeatTotal');
        const previousSeats = @json(collect(old('seat_ids', []))->map(fn ($seatId) => (string) $seatId)->values());
        const selectedSeats = new Map();

        const formatCurrency = cents => `$${(cents / 100).toFixed(2)}`;

        const renderSelectionInputs = () => {
            seatSelections.innerHTML = '';

            selectedSeats.forEach(seat => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'seat_ids[]';
                input.value = seat.id;
                seatSelections.appendChild(input);
            });
        };

        const renderSelectionSummary = () => {
            const seats = Array.from(selectedSeats.values());
            const totalCents = seats.reduce((sum, seat) => sum + seat.priceCents, 0);

            if (! seats.length) {
                selectedSeatCount.textContent = 'No seats selected yet.';
                selectedSeatList.innerHTML = '';
                selectedSeatTotal.textContent = 'Total: $0.00';
                renderSelectionInputs();
                return;
            }

            selectedSeatCount.textContent = `${seats.length} seat${seats.length === 1 ? '' : 's'} selected`;
            selectedSeatList.innerHTML = seats
                .map(seat => `<div class="selected-seat-item"><span>${seat.label}</span><span>${seat.price}</span></div>`)
                .join('');
            selectedSeatTotal.textContent = `Total: ${formatCurrency(totalCents)}`;
            renderSelectionInputs();
        };

        const toggleSeat = button => {
            const seat = {
                id: button.dataset.seatId,
                label: button.dataset.seatLabel,
                price: button.dataset.seatPrice,
                priceCents: Number(button.dataset.seatPriceCents),
            };

            if (selectedSeats.has(seat.id)) {
                selectedSeats.delete(seat.id);
                button.classList.remove('selected');
            } else {
                selectedSeats.set(seat.id, seat);
                button.classList.add('selected');
            }

            renderSelectionSummary();
        };

        seatButtons.forEach(button => {
            if (previousSeats.includes(button.dataset.seatId)) {
                selectedSeats.set(button.dataset.seatId, {
                    id: button.dataset.seatId,
                    label: button.dataset.seatLabel,
                    price: button.dataset.seatPrice,
                    priceCents: Number(button.dataset.seatPriceCents),
                });
                button.classList.add('selected');
            }

            button.addEventListener('click', () => toggleSeat(button));
        });

        renderSelectionSummary();
    </script>
@endsection
