<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::latest()->get();

        return view('pages.testimonials-crud.index', [
            'testimonials' => $testimonials,
            'layout' => 'side-menu',
        ]);
    }

    public function show(Testimonial $testimonial)
    {
        $userBookings = [];
        if ($testimonial->user_id) {
            $userBookings = \App\Models\Booking::where('user_id', $testimonial->user_id)->latest()->get();
        }

        return view('pages.testimonials-crud.show', [
            'testimonial' => $testimonial,
            'userBookings' => $userBookings,
            'layout' => 'side-menu',
        ]);
    }

    public function create()
    {
        return view('pages.testimonials-crud.create', [
            'layout' => 'side-menu',
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'role'    => 'nullable|string|max:255',
            'rating'  => 'required|integer|min:1|max:5',
            'message' => 'required|string',
            'photo'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only([
            'name', 'role', 'rating', 'message'
        ]);

        $data['is_active'] = $request->boolean('is_active') ? 1 : 0;
        $data['status'] = 'approved'; 

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('testimonials', 'public');
        }

        Testimonial::create($data);
        Cache::forget('homepage_data');

        return redirect()
            ->route('admin.testimonials.index')
            ->with('success', 'Testimonial created.');
    }

    public function edit(Testimonial $testimonial)
    {
        if ($testimonial->user_id) {
            return redirect()->route('admin.testimonials.index')->with('error', 'Cannot edit user-submitted testimonials.');
        }

        return view('pages.testimonials-crud.edit', [
            'testimonial' => $testimonial,
            'layout' => 'side-menu',
        ]);
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        if ($testimonial->user_id) {
            return redirect()->route('admin.testimonials.index')->with('error', 'Cannot edit user-submitted testimonials.');
        }

        $request->validate([
            'name'    => 'required|string|max:255',
            'role'    => 'nullable|string|max:255',
            'rating'  => 'required|integer|min:1|max:5',
            'message' => 'required|string',
            'photo'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only([
            'name', 'role', 'rating', 'message'
        ]);

        $data['is_active'] = $request->boolean('is_active') ? 1 : 0;

        if ($request->hasFile('photo')) {
            if ($testimonial->photo && Storage::disk('public')->exists($testimonial->photo)) {
                Storage::disk('public')->delete($testimonial->photo);
            }
            $data['photo'] = $request->file('photo')->store('testimonials', 'public');
        }

        $testimonial->update($data);
        Cache::forget('homepage_data');

        return redirect()
            ->route('admin.testimonials.index')
            ->with('success', 'Testimonial updated.');
    }

    public function approve(Testimonial $testimonial)
    {
        $testimonial->update([
            'status'    => 'approved',
            'is_active' => 1,
        ]);
        Cache::forget('homepage_data');
        return back()->with('success', 'Testimonial approved and published.');
    }

    public function hide(Testimonial $testimonial)
    {
        $testimonial->update([
            'status'    => 'hidden',
            'is_active' => 0,
        ]);
        Cache::forget('homepage_data');
        return back()->with('success', 'Testimonial hidden from website.');
    }

    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();
        Cache::forget('homepage_data');

        return back()->with('success', 'Testimonial deleted.');
    }
}