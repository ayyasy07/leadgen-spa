<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;

class TestimonialController extends Controller
{
    public function index()
    {
        // Ambil data testi yang aktif aja
        $testimonials = Testimonial::where('is_active', 1)->latest()->get();
        
        // Mapping ke JSON
        $testimonialsJson = $testimonials->map(function($t) {
            return [
                'name' => $t->name,
                'role' => $t->role ?? 'Customer',
                'rating' => $t->rating,
                'message' => $t->message,
                'photo' => $t->photo ? asset('storage/'.$t->photo) : null,
            ];
        });

        return view('user.pages.testimonials', compact('testimonialsJson'));
    }
}