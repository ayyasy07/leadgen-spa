@extends('user.layouts.main')

@section('title', $booking->booking_code . ' — Booking History')
@section('footer_type', 'grid')

@push('styles')
<style>
    /* CSS Lu Tetep Aman, I Tambahin Dikit Buat Rapihin */
    .page-title { padding: 46px 0 8px; max-width: 900px; margin: 0 auto; padding-left: 24px; padding-right: 24px; }
    .back-btn { width: 40px; height: 40px; border-radius: 50%; background: #fff; display: flex; align-items: center; justify-content: center; box-shadow: 0 6px 16px rgba(0, 0, 0, .08); margin-bottom: 22px; font-size: 14px; color: var(--ink); transition: .25s; text-decoration: none; }
    .back-btn:hover { background: var(--primary); color: #fff; }
    .page-title h1 { font-size: 26px; font-weight: 800; margin-bottom: 8px; }
    .detail-wrap { max-width: 900px; margin: 0 auto; padding: 20px 24px 90px; }
    .card { background: #fff; border-radius: 16px; padding: 32px 36px; box-shadow: 0 5px 25px rgba(0, 0, 0, .04); border: 1px solid var(--line); margin-bottom: 20px; }
    .card h2 { font-size: 16px; font-weight: 700; margin-bottom: 20px; color: var(--ink); }
    .code-big { font-family: monospace; font-size: 22px; font-weight: 800; color: var(--primary); letter-spacing: 1px; margin-bottom: 8px; }
    .meta-row { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px dashed var(--line); font-size: 14px; }
    .meta-row:last-child { border-bottom: none; }
    .meta-row .label { color: var(--gray); font-weight: 600; }
    .meta-row .value { color: var(--ink); font-weight: 600; text-align: right; }
    .status-badge { display: inline-flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 700; padding: 6px 14px; border-radius: 20px; text-transform: uppercase; letter-spacing: .5px; }
    .status-badge i { font-size: 11px; }
    .status-badge.pending { background: rgba(245,158,11,.15); color: #d97706; }
    .status-badge.paid { background: rgba(34,197,94,.15); color: #16a34a; }
    .status-badge.completed { background: rgba(34,197,94,.15); color: #16a34a; }
    .status-badge.cancelled { background: rgba(239,68,68,.15); color: #dc2626; }
    .status-badge.no-show { background: rgba(100,116,139,.15); color: #64748b; }
    .status-badge.expired { background: rgba(100,116,139,.15); color: #64748b; }
    .items-list { margin-top: 10px; }
    .item-row { display: flex; justify-content: space-between; padding: 14px 0; border-bottom: 1px dashed var(--line); font-size: 14px; }
    .item-row:last-child { border-bottom: none; }
    .item-row .iname { color: var(--ink); font-weight: 700; display: block; margin-bottom: 4px; }
    .item-row .imeta { color: var(--gray); font-size: 12.5px; }
    .item-row .iprice { color: var(--primary); font-weight: 700; }
    .fee-row { display: flex; justify-content: space-between; padding: 10px 0; font-size: 13.5px; color: #d97706; font-weight: 700; border-top: 1px dashed var(--line); }
    .total-row { display: flex; justify-content: space-between; margin-top: 20px; padding-top: 20px; border-top: 2px solid var(--line); font-size: 16px; font-weight: 700; }
    .total-row .amount { color: var(--primary); font-size: 20px; }
    .notes-box { background: #fef3c7; border-left: 4px solid #f59e0b; padding: 14px 18px; border-radius: 8px; font-size: 13.5px; color: #92400e; line-height: 1.6; }
    .alert { padding: 16px 20px; border-radius: 12px; font-size: 13.5px; line-height: 1.6; margin-bottom: 20px; display: flex; gap: 10px; align-items: flex-start; }
    .alert.success { background: rgba(34, 197, 94, .1); border-left: 4px solid #16a34a; color: #15803d; }
    .alert.error { background: rgba(239, 68, 68, .1); border-left: 4px solid #dc2626; color: #b91c1c; }
    
    /* Payment & Action CSS (Sama kyk sebelumnya) */
    .payment-info-box { background: linear-gradient(135deg, #fff8e6 0%, #fffbf0 100%); border: 1.5px solid rgba(245, 158, 11, .25); border-radius: 14px; padding: 18px 22px; margin-top: 10px; }
    .payment-info-box .pi-head { display: flex; align-items: center; gap: 10px; margin-bottom: 14px; }
    .payment-info-box .pi-head i { color: #d97706; font-size: 16px; }
    .payment-info-box .pi-head span { font-size: 14px; font-weight: 800; color: #7a4a08; }
    .payment-info-box .pi-row { display: flex; justify-content: space-between; padding: 8px 0; font-size: 13px; border-bottom: 1px dashed rgba(217, 119, 6, .2); }
    .payment-info-box .pi-row:last-child { border-bottom: none; }
    .payment-info-box .pi-row .pi-label { color: #8a5a06; font-weight: 600; }
    .payment-info-box .pi-row .pi-value { color: #7a4a08; font-weight: 800; font-family: monospace; text-align: right; word-break: break-all; }
    .btn-pay-now { display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; padding: 14px 22px; border-radius: 30px; background: linear-gradient(135deg, #d97706 0%, #b45309 100%); color: #fff; border: none; font-size: 13.5px; font-weight: 700; letter-spacing: .4px; cursor: pointer; transition: all .25s; text-decoration: none; box-shadow: 0 8px 20px -6px rgba(217, 119, 6, .5); margin-top: 14px; }
    .btn-pay-now:hover { transform: translateY(-2px); box-shadow: 0 12px 26px -6px rgba(217, 119, 6, .6); }
    .action-section { border-top: 2px solid var(--line); padding-top: 24px; margin-top: 8px; }
    .action-section:first-child { border-top: none; padding-top: 0; margin-top: 0; }
    .action-section h3 { font-size: 15px; font-weight: 700; color: var(--ink); margin-bottom: 8px; }
    .action-section p { font-size: 13px; color: var(--gray); margin-bottom: 16px; line-height: 1.6; }
    .action-section p strong { color: var(--ink); font-weight: 700; }
    .btn-cancel { display: inline-flex; align-items: center; gap: 8px; background: #fff; color: #dc2626; border: 2px solid #dc2626; padding: 11px 22px; border-radius: 30px; font-size: 12.5px; font-weight: 700; letter-spacing: .5px; text-transform: uppercase; cursor: pointer; transition: all .25s; text-decoration: none; }
    .btn-cancel:hover { background: #dc2626; color: #fff; transform: translateY(-2px); box-shadow: 0 8px 18px rgba(220, 38, 38, .25); }
    .btn-wa { display: inline-flex; align-items: center; gap: 8px; background: #25d366; color: #fff; padding: 11px 22px; border-radius: 30px; font-size: 12.5px; font-weight: 700; letter-spacing: .5px; text-transform: uppercase; text-decoration: none; transition: all .25s; }
    .btn-wa:hover { background: #1da851; transform: translateY(-2px); box-shadow: 0 8px 18px rgba(37, 211, 102, .3); }
    .btn-wa-outline { display: inline-flex; align-items: center; gap: 8px; background: #fff; color: #25d366; border: 2px solid #25d366; padding: 11px 22px; border-radius: 30px; font-size: 12.5px; font-weight: 700; letter-spacing: .5px; text-transform: uppercase; text-decoration: none; transition: all .25s; }
    .btn-wa-outline:hover { background: #25d366; color: #fff; transform: translateY(-2px); box-shadow: 0 8px 18px rgba(37, 211, 102, .3); }
    
    /* Modal CSS (Sama kyk sebelumnya) */
    .modal-overlay { position: fixed; inset: 0; background: rgba(0, 0, 0, .5); z-index: 9999; display: none; align-items: center; justify-content: center; padding: 20px; backdrop-filter: blur(2px); }
    .modal-overlay.active { display: flex; }
    .modal-box { background: #fff; border-radius: 20px; max-width: 500px; width: 100%; max-height: 90vh; overflow-y: auto; padding: 32px; position: relative; animation: modalIn .25s ease; }
    @keyframes modalIn { from { opacity: 0; transform: translateY(20px) scale(.95); } to { opacity: 1; transform: translateY(0) scale(1); } }
    .modal-box h3 { font-size: 20px; font-weight: 800; color: var(--ink); margin-bottom: 8px; }
    .modal-box .subtitle { font-size: 13px; color: var(--gray); margin-bottom: 20px; line-height: 1.6; }
    .consequence-box { background: rgba(245, 158, 11, .08); border-left: 4px solid #f59e0b; padding: 14px 18px; border-radius: 10px; font-size: 13px; color: #92400e; line-height: 1.6; margin-bottom: 16px; }
    .consequence-box.danger { background: rgba(239, 68, 68, .08); border-left-color: #dc2626; color: #b91c1c; }
    .modal-field { margin-bottom: 16px; }
    .modal-field label { display: block; font-size: 12.5px; font-weight: 700; color: var(--ink); margin-bottom: 8px; }
    .modal-field select, .modal-field textarea { width: 100%; border: 1.5px solid var(--line); border-radius: 10px; padding: 12px 14px; font-size: 13.5px; font-family: inherit; background: #fff; color: var(--ink); transition: border-color .2s; }
    .modal-field select:focus, .modal-field textarea:focus { outline: none; border-color: var(--primary); }
    .modal-field textarea { resize: vertical; min-height: 80px; }
    .modal-actions { display: flex; gap: 10px; justify-content: flex-end; flex-wrap: wrap; }
    .btn-secondary { padding: 11px 22px; border-radius: 30px; background: #f1f5f9; color: var(--ink); border: none; font-size: 12.5px; font-weight: 700; letter-spacing: .5px; text-transform: uppercase; cursor: pointer; transition: background .2s; }
    .btn-secondary:hover { background: #e2e8f0; }
    .btn-confirm-cancel { padding: 11px 22px; border-radius: 30px; background: #dc2626; color: #fff; border: none; font-size: 12.5px; font-weight: 700; letter-spacing: .5px; text-transform: uppercase; cursor: pointer; transition: all .2s; }
    .btn-confirm-cancel:hover:not(:disabled) { background: #b91c1c; transform: translateY(-2px); box-shadow: 0 8px 18px rgba(220, 38, 38, .3); }
    .btn-confirm-cancel:disabled { opacity: .45; cursor: not-allowed; }

    /* FORM TESTIMONI CSS (NEW) */
    .testi-box { background: #f8fafc; border: 1px solid var(--line); border-radius: 12px; padding: 24px; margin-top: 20px; }
    .testi-form-group { margin-bottom: 16px; }
    .testi-label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 8px; color: var(--ink); }
    .testi-textarea { width: 100%; padding: 12px; border: 1.5px solid var(--line); border-radius: 10px; font-family: inherit; font-size: 13.5px; min-height: 100px; }
    .testi-textarea:focus { outline: none; border-color: var(--primary); }
    .star-rating { display: flex; gap: 6px; font-size: 22px; cursor: pointer; color: #e2e8f0; }
    .star-rating .active { color: #fbbf24; }
    .testi-result-stars { color: #fbbf24; font-size: 14px; margin-bottom: 10px; }
    .testi-result-msg { font-size: 14px; color: var(--gray); font-style: italic; line-height: 1.6; }

    @media (max-width: 600px) { .card { padding: 24px 20px; } .meta-row { flex-direction: column; gap: 4px; } .meta-row .value { text-align: left; } .modal-box { padding: 24px; } }
</style>
@endpush

@section('content')

    <div class="page-title">
        <a href="{{ route('history.index') }}" class="back-btn"><i class="fas fa-arrow-left"></i></a>
        <h1>Booking Details</h1>
    </div>

    <div class="detail-wrap">

        @if(session('success'))
            <div class="alert success"><i class="fas fa-check-circle" style="font-size:16px;margin-top:1px"></i><div>{{ session('success') }}</div></div>
        @endif
        @if(session('error'))
            <div class="alert error"><i class="fas fa-exclamation-circle" style="font-size:16px;margin-top:1px"></i><div>{{ session('error') }}</div></div>
        @endif

        @php
            $statusIcon = [
                'pending' => 'fa-clock', 'paid' => 'fa-check-circle', 'completed' => 'fa-check-double',
                'cancelled' => 'fa-times-circle', 'no-show' => 'fa-user-slash', 'expired' => 'fa-hourglass-end',
            ][$booking->status] ?? 'fa-clock';
            $treatmentTime = \Carbon\Carbon::parse($booking->booking_date->format('Y-m-d') . ' ' . $booking->booking_time);
            $isPast = $treatmentTime->isPast();
        @endphp

        {{-- BOOKING CODE --}}
        <div class="card">
            <h2>Booking Code</h2>
            <div class="code-big">{{ $booking->booking_code }}</div>
            <span class="status-badge {{ $booking->status }}"><i class="fas {{ $statusIcon }}"></i> {{ $booking->status_label }}</span>
        </div>

        {{-- PAY NOW --}}
        @if($booking->canBePaid())
            <div class="card" style="border: 1.5px solid rgba(217, 119, 6, .3); background: linear-gradient(135deg, #fffbf0 0%, #fff 100%);">
                <h2 style="color: #7a4a08;"><i class="fas fa-clock" style="color: #d97706; margin-right: 8px;"></i> Awaiting Payment</h2>
                <p style="font-size:13.5px;color:#8a5a06;line-height:1.6;margin-bottom:4px;">Please complete your payment before <strong>{{ $booking->expired_at ? $booking->expired_at->format('d M Y, H:i') : 'the time runs out' }}</strong>.</p>
                <form action="{{ route('payment.create', $booking->booking_code) }}" method="POST" style="margin:0;">
                    @csrf
                    <input type="hidden" name="payment_method" value="{{ $booking->payment_method }}">
                    <input type="hidden" name="payment_method_name" value="{{ $booking->payment_method_name }}">
                    <input type="hidden" name="payment_fee" value="{{ $booking->payment_fee }}">
                    <button type="submit" class="btn-pay-now"><i class="fas fa-credit-card"></i> Pay Now</button>
                </form>
            </div>
        @endif

        {{-- BOOKING INFO --}}
        <div class="card">
            <h2>Booking Information</h2>
            <div class="meta-row"><span class="label">Name</span><span class="value">{{ $booking->customer_name }}</span></div>
            <div class="meta-row"><span class="label">WhatsApp Number</span><span class="value">{{ $booking->customer_phone }}</span></div>
            <div class="meta-row"><span class="label">Booking Date</span><span class="value">{{ $booking->booking_date->format('l, d F Y') }}</span></div>
            <div class="meta-row"><span class="label">Time</span><span class="value">{{ $booking->booking_time }}</span></div>
            <div class="meta-row"><span class="label">Booked At</span><span class="value">{{ $booking->created_at->format('d M Y, H:i') }}</span></div>
            @if($booking->paid_at)
                <div class="meta-row"><span class="label">Paid At</span><span class="value" style="color:#16a34a;font-weight:700;">{{ $booking->paid_at->format('d M Y, H:i') }}</span></div>
            @endif
            @if($booking->status === 'cancelled')
                <div class="meta-row"><span class="label">Cancelled At</span><span class="value">{{ $booking->cancelled_at ? $booking->cancelled_at->format('d M Y, H:i') : '-' }}</span></div>
                @if($booking->cancel_reason) <div class="meta-row"><span class="label">Cancel Reason</span><span class="value">{{ $booking->cancel_reason }}</span></div> @endif
                @if($booking->refund_percent > 0) <div class="meta-row"><span class="label">Refund</span><span class="value" style="color:#16a34a">{{ $booking->refund_percent }}%</span></div> @endif
            @endif
        </div>

        {{-- PAYMENT INFO --}}
        @if($booking->payment_method)
            <div class="card">
                <h2>Payment Information</h2>
                <div class="payment-info-box">
                    <div class="pi-head"><i class="fas fa-credit-card"></i><span>{{ $booking->payment_method_name ?: $booking->payment_method }}</span></div>
                    @if($booking->payment_reference) <div class="pi-row"><span class="pi-label">Reference</span><span class="pi-value">{{ $booking->payment_reference }}</span></div> @endif
                    <div class="pi-row"><span class="pi-label">Subtotal</span><span class="pi-value">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span></div>
                    @if($booking->payment_fee > 0) <div class="pi-row"><span class="pi-label">Service Fee</span><span class="pi-value">Rp {{ number_format($booking->payment_fee, 0, ',', '.') }}</span></div> @endif
                    <div class="pi-row"><span class="pi-label"><strong>Total Amount</strong></span><span class="pi-value" style="font-size:15px;color:#7a4a08;">Rp {{ number_format($booking->payment_amount ?: $booking->total_price, 0, ',', '.') }}</span></div>
                    @if($booking->payment_status) <div class="pi-row"><span class="pi-label">Status</span><span class="pi-value" style="text-transform:uppercase;">{{ $booking->payment_status }}</span></div> @endif
                </div>
            </div>
        @endif

        {{-- ITEMS --}}
        <div class="card">
            <h2>Booking Items</h2>
            <div class="items-list">
                @foreach($booking->items as $item)
                    <div class="item-row">
                        <div><span class="iname">{{ $item['name'] }}</span><span class="imeta">{{ $item['duration'] }} · {{ $item['qty'] }} {{ $item['unit'] === 'couple' ? 'package' : 'person' }}</span></div>
                        <span class="iprice">Rp {{ number_format($item['subtotal'] ?? ($item['price'] * $item['qty']), 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
            @if($booking->payment_fee > 0) <div class="fee-row"><span>Service Fee</span><span>Rp {{ number_format($booking->payment_fee, 0, ',', '.') }}</span></div> @endif
            <div class="total-row"><span>Total</span><span class="amount">Rp {{ number_format($booking->payment_amount ?: $booking->total_price, 0, ',', '.') }}</span></div>
        </div>

        {{-- NOTES --}}
        @if($booking->notes)
            <div class="card"><h2>Notes</h2><div class="notes-box">{{ $booking->notes }}</div></div>
        @endif

        {{-- TESTIMONIAL SECTION --}}
        @if($booking->status === 'completed')
            <div class="card" style="border: 1.5px solid rgba(59, 130, 246, .3); background: linear-gradient(135deg, #f0f9ff 0%, #fff 100%);">
                <h2 style="color: #1d4ed8;"><i class="fas fa-star" style="color: #3b82f6; margin-right: 8px;"></i> Your Testimonial</h2>

                @if($testimonial)
                    <div class="testi-box">
                        <div class="testi-result-stars">
                            @for($i=1; $i<=5; $i++) <i class="fas fa-star" style="opacity: {{ $i <= $testimonial->rating ? 1 : 0.3 }}"></i> @endfor
                        </div>
                        <div class="testi-result-msg">"{{ $testimonial->message }}"</div>
                        
                        @if(!$testimonial->is_edited)
                            <div style="margin-top: 20px; padding-top: 20px; border-top: 1px dashed var(--line);">
                                <p style="font-size: 12px; color: var(--gray); margin-bottom: 10px;">You can edit this testimonial once.</p>
                                <button onclick="document.getElementById('editTestiForm').style.display='block'; this.style.display='none';" style="font-size: 12px; font-weight: 700; color: #1d4ed8; background: none; border: none; cursor: pointer; padding:0;">Edit Testimonial</button>
                            </div>
                            
                            <div id="editTestiForm" style="display: none; margin-top: 20px;">
                                <form action="{{ route('history.testimonial.update', $booking->booking_code) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="testi-form-group">
                                        <label class="testi-label">Rating</label>
                                        <div class="star-rating" id="editStarRating">
                                            @for($i=1; $i<=5; $i++)
                                                <i class="{{ $i <= $testimonial->rating ? 'fas active' : 'far' }} fa-star" data-val="{{ $i }}"></i>
                                            @endfor
                                        </div>
                                        <input type="hidden" name="rating" id="editRatingInput" value="{{ $testimonial->rating }}" required>
                                    </div>
                                    <div class="testi-form-group">
                                        <label class="testi-label">Message</label>
                                        <textarea name="message" class="testi-textarea" rows="4" required>{{ $testimonial->message }}</textarea>
                                    </div>
                                    <button type="submit" class="btn-pay-now" style="background: #3b82f6; padding: 10px 20px; width: auto; margin-top: 0;">Save Changes</button>
                                </form>
                            </div>
                        @else
                            <div style="margin-top: 15px; font-size: 12px; color: #999;"><i class="fas fa-lock"></i> You have edited this testimonial.</div>
                        @endif
                    </div>
                @else
                    <div class="testi-box">
                        <form action="{{ route('history.testimonial.store', $booking->booking_code) }}" method="POST">
                            @csrf
                            <div class="testi-form-group">
                                <label class="testi-label">Rating</label>
                                <div class="star-rating" id="starRating">
                                    <i class="far fa-star" data-val="1"></i>
                                    <i class="far fa-star" data-val="2"></i>
                                    <i class="far fa-star" data-val="3"></i>
                                    <i class="far fa-star" data-val="4"></i>
                                    <i class="far fa-star" data-val="5"></i>
                                </div>
                                <input type="hidden" name="rating" id="ratingInput" required>
                            </div>
                            <div class="testi-form-group">
                                <label class="testi-label">Your Testimonial</label>
                                <textarea name="message" class="testi-textarea" rows="4" required placeholder="Share your experience..."></textarea>
                            </div>
                            <button type="submit" class="btn-pay-now" style="background: #3b82f6; padding: 12px 24px;">Submit Testimonial</button>
                        </form>
                    </div>
                @endif
            </div>
        @endif

        {{-- ACTION SECTIONS --}}
        @php
            $waNumber = '';
            if ($adminWhatsapp) {
                $waNumber = preg_replace('/[^0-9]/', '', $adminWhatsapp);
                if (substr($waNumber, 0, 1) === '0') $waNumber = '62' . substr($waNumber, 1);
                if (substr($waNumber, 0, 1) === '8') $waNumber = '62' . $waNumber;
            }
        @endphp

        {{-- SECTION: DOWNLOAD BOOKING PROOF --}}
        <div class="card">
            <div class="action-section">
                <h3>Booking Confirmation</h3>
                <p>Download or print your booking confirmation for your personal records.</p>
                <a href="{{ route('history.proof', $booking->booking_code) }}" target="_blank" rel="noopener" class="btn-wa-outline" style="background:#fff;color:#3b82f6;border-color:#3b82f6"><i class="fas fa-file-download"></i> Download Booking Proof</a>
            </div>
        </div>

        {{-- SECTION: NEED HELP? --}}
        @if($booking->canBeCancelled() && $waNumber)
            @php $waMsgHelp = "Hello Admin, I need help with my booking *{$booking->booking_code}*.\n\nName: {$booking->customer_name}\nDate: " . $booking->booking_date->format('d M Y') . " {$booking->booking_time}"; @endphp
            <div class="card">
                <div class="action-section">
                    <h3>Need Help?</h3>
                    <p>Experiencing issues with your booking? Contact the admin via WhatsApp for quick assistance.</p>
                    <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode($waMsgHelp) }}" target="_blank" rel="noopener" class="btn-wa-outline"><i class="fab fa-whatsapp"></i> Chat Admin via WhatsApp</a>
                </div>
            </div>
        @endif

        {{-- SECTION: CANCEL BOOKING --}}
        @if($booking->canBeCancelled() && !$isPast)
            <div class="card">
                <div class="action-section">
                    <h3>Cancel Booking</h3>
                    <p>You can cancel this booking. Please note that cancellation policies may apply.</p>
                    <button type="button" class="btn-cancel" onclick="document.getElementById('cancelModal').classList.add('active')"><i class="fas fa-times-circle"></i> Cancel Booking</button>
                </div>
            </div>
        @endif
    </div>

    {{-- Modal Cancel (Sama kyk sebelumnya) --}}
    <div class="modal-overlay" id="cancelModal">
        <div class="modal-box">
            <h3>Cancel Booking?</h3>
            <p class="subtitle">Are you sure you want to cancel this booking? This action cannot be undone.</p>
            
            <form action="{{ route('history.cancel', $booking->booking_code) }}" method="POST">
                @csrf
                <div class="modal-field">
                    <label>Reason for cancellation</label>
                    <select name="reason_category" required>
                        <option value="">Select a reason...</option>
                        <option value="changed_mind">Changed mind</option>
                        <option value="sick">Sick</option>
                        <option value="urgent">Urgent matter</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div class="modal-field">
                    <label>Additional details (optional)</label>
                    <textarea name="reason_detail" placeholder="Tell us more..."></textarea>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn-secondary" onclick="document.getElementById('cancelModal').classList.remove('active')">Keep Booking</button>
                    <button type="submit" class="btn-confirm-cancel">Yes, Cancel</button>
                </div>
            </form>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    // Script Star Rating FE (Form Utama & Edit)
    document.addEventListener('DOMContentLoaded', function() {
        function setupStars(containerId, inputId) {
            const container = document.getElementById(containerId);
            if (!container) return;
            const input = document.getElementById(inputId);
            const stars = container.querySelectorAll('i');

            stars.forEach(star => {
                star.addEventListener('click', function() {
                    const val = parseInt(this.dataset.val);
                    input.value = val;
                    stars.forEach(s => {
                        if (parseInt(s.dataset.val) <= val) {
                            s.classList.remove('far');
                            s.classList.add('fas', 'active');
                        } else {
                            s.classList.remove('fas', 'active');
                            s.classList.add('far');
                        }
                    });
                });
            });
        }

        setupStars('starRating', 'ratingInput');
        setupStars('editStarRating', 'editRatingInput');
    });
</script>
@endpush