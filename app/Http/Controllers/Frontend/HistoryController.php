<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Testimonial;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HistoryController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please log in to view your history.');
        }

        $bookings = Booking::where('user_id', Auth::id())->orderByDesc('created_at')->paginate(10);
        $myTestimonials = Testimonial::where('user_id', Auth::id())->latest()->get();
        
        $testimonialBookingIds = $myTestimonials->pluck('booking_id')->toArray();
        
        // Eligible: HANYA COMPLETED
        $eligibleBookings = Booking::where('user_id', Auth::id())
            ->where('status', Booking::STATUS_COMPLETED)
            ->whereNotIn('id', $testimonialBookingIds)
            ->get();

        return view('user.pages.history', compact('bookings', 'myTestimonials', 'eligibleBookings'));
    }

    public function show($code)
    {
        if (!Auth::check()) return redirect()->route('login');

        $booking = Booking::where('booking_code', $code)->where('user_id', Auth::id())->firstOrFail();
        $adminWhatsapp = Setting::get('social_whatsapp');
        if (empty($adminWhatsapp)) $adminWhatsapp = Setting::get('contact_phone', '');
        if ($adminWhatsapp && preg_match('/wa\.me\/([0-9]+)/', $adminWhatsapp, $m)) $adminWhatsapp = $m[1];

        // Ambil Testi milik booking ini (jika ada)
        $testimonial = Testimonial::where('booking_id', $booking->id)->first();

        return view('user.pages.history-detail', compact('booking', 'adminWhatsapp', 'testimonial'));
    }

    public function proof($code)
    {
        if (!Auth::check()) return redirect()->route('login');
        $booking = Booking::where('booking_code', $code)->where('user_id', Auth::id())->firstOrFail();
        $spaInfo = [
            'name'    => Setting::get('site_name', 'LeadGen Spa'),
            'address' => Setting::get('contact_address', ''),
            'phone'   => Setting::get('contact_phone', ''),
            'email'   => Setting::get('contact_email', ''),
        ];
        return view('user.pages.booking-proof', compact('booking', 'spaInfo'));
    }

    public function cancel(Request $request, $code)
    {
        if (!Auth::check()) return redirect()->route('login');
        $booking = Booking::where('booking_code', $code)->where('user_id', Auth::id())->firstOrFail();

        if (!$booking->canBeCancelled()) return back()->with('error', 'This booking cannot be cancelled.');

        $validated = $request->validate([
            'reason_category' => 'required|string|in:changed_mind,sick,urgent,other',
            'reason_detail'   => 'nullable|string|max:500',
        ]);

        $reasonMap = ['changed_mind' => 'Changed mind', 'sick' => 'Sick', 'urgent' => 'Urgent matter', 'other' => 'Other'];
        $reasonText = $reasonMap[$validated['reason_category']];
        if ($validated['reason_category'] === 'other' && !empty($validated['reason_detail'])) {
            $reasonText .= ': ' . $validated['reason_detail'];
        }

        $booking->status = Booking::STATUS_CANCELLED;
        $booking->cancel_reason = $reasonText;
        $booking->save();

        $refundPercent = (int) $booking->refund_percent;
        if ($refundPercent > 0) {
            return redirect()->route('history.show', $booking->booking_code)->with('success', "Booking cancelled. You are entitled to a {$refundPercent}% refund.");
        }
        return redirect()->route('history.show', $booking->booking_code)->with('success', 'Booking successfully cancelled.');
    }

    // ==========================================
    // TESTIMONIAL LOGIC
    // ==========================================

    public function storeTestimonial(Request $request, $code)
    {
        if (!Auth::check()) return redirect()->route('login');
        
        $booking = Booking::where('booking_code', $code)->where('user_id', Auth::id())->firstOrFail();

        // Validasi ketat: Harus completed & belum ada testi
        if ($booking->status !== Booking::STATUS_COMPLETED) {
            return back()->with('error', 'You can only leave a testimonial for completed bookings.');
        }

        if (Testimonial::where('booking_id', $booking->id)->exists()) {
            return back()->with('error', 'You have already submitted a testimonial for this booking.');
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'message' => 'required|string|max:1000',
        ]);

        Testimonial::create([
            'user_id' => Auth::id(),
            'booking_id' => $booking->id,
            'name' => Auth::user()->name,
            'role' => 'Customer',
            'rating' => $request->rating,
            'message' => $request->message,
            'is_active' => 1,
            'status' => 'approved',
            'is_edited' => 0,
        ]);

        return back()->with('success', 'Thank you! Your testimonial has been published.');
    }

    public function updateTestimonial(Request $request, $code)
    {
        if (!Auth::check()) return redirect()->route('login');

        $booking = Booking::where('booking_code', $code)->where('user_id', Auth::id())->firstOrFail();
        $testimonial = Testimonial::where('booking_id', $booking->id)->firstOrFail();

        if ($testimonial->is_edited) {
            return back()->with('error', 'You can only edit your testimonial once.');
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'message' => 'required|string|max:1000',
        ]);

        $testimonial->update([
            'rating' => $request->rating,
            'message' => $request->message,
            'is_edited' => 1,
        ]);

        return back()->with('success', 'Your testimonial has been updated.');
    }
}