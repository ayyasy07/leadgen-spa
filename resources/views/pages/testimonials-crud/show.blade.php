@extends('../layout/' . $layout)

@section('subhead')
    <title>View Testimonial - Icewall</title>
@endsection

@section('subcontent')

    {{-- HEADER --}}
    <div class="intro-y flex items-center mt-8">
        <h2 class="text-lg font-medium mr-auto">Testimonial Detail</h2>
        <a href="{{ route('admin.testimonials.index') }}" class="btn btn-outline-secondary shadow-sm">
            <i data-feather="arrow-left" class="w-4 h-4 mr-1"></i> Back to List
        </a>
    </div>

    <div class="grid grid-cols-12 gap-6 mt-5">
        
        {{-- KOLOM KIRI: KONTEN TESTIMONI --}}
        <div class="intro-y col-span-12 lg:col-span-7">
            <div class="box p-5">
                <div class="flex items-center border-b border-slate-200/60 pb-5 mb-5">
                    {{-- Avatar --}}
                    <div class="w-12 h-12 image-fit zoom-in">
                        <img alt="{{ $testimonial->name }}" class="rounded-full" src="{{ $testimonial->photo ? asset('storage/'.$testimonial->photo) : 'https://ui-avatars.com/api/?name='.urlencode($testimonial->name).'&background=3b82f6&color=fff' }}">
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-medium">{{ $testimonial->name }}</h3>
                        <div class="text-slate-500 text-xs mt-0.5">{{ $testimonial->role ?? 'Customer' }}</div>
                    </div>
                    <div class="ml-auto text-right">
                        <div class="flex items-center justify-end mb-1">
                            @for($i = 1; $i <= 5; $i++)
                                <i data-feather="star" class="w-4 h-4" style="{{ $i <= $testimonial->rating ? 'fill:#fbbf24;stroke:#fbbf24;' : 'fill:#e2e8f0;stroke:#e2e8f0;' }}"></i>
                            @endfor
                        </div>
                        <div class="text-xs text-slate-500">{{ $testimonial->created_at->format('d M Y, H:i') }}</div>
                    </div>
                </div>

                <div class="text-slate-600 text-base italic leading-relaxed mb-8">
                    "{{ $testimonial->message }}"
                </div>

                <div class="border-t border-slate-200/60 pt-5 flex items-center justify-between">
                    <div>
                        <span class="text-slate-500 text-sm mr-2">Status:</span>
                        @if($testimonial->status === 'pending')
                            <span class="px-2 py-1 rounded text-xs font-medium bg-warning text-white">Pending</span>
                        @elseif($testimonial->status === 'approved')
                            <span class="px-2 py-1 rounded text-xs font-medium bg-success text-white">Approved</span>
                        @else
                            <span class="px-2 py-1 rounded text-xs font-medium bg-slate-500 text-white">Hidden</span>
                        @endif
                    </div>
                    
                    <div class="flex gap-2">
                        @if($testimonial->status !== 'approved')
                            <form action="{{ route('admin.testimonials.approve', $testimonial) }}" method="POST">
                                @csrf
                                <button class="btn btn-success shadow-md">
                                    <i data-feather="check-circle" class="w-4 h-4 mr-1"></i> Approve
                                </button>
                            </form>
                        @endif

                        @if($testimonial->status !== 'hidden')
                            <form action="{{ route('admin.testimonials.hide', $testimonial) }}" method="POST">
                                @csrf
                                <button class="btn btn-warning shadow-md">
                                    <i data-feather="eye-off" class="w-4 h-4 mr-1"></i> Hide
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN: USER HISTORY --}}
        <div class="intro-y col-span-12 lg:col-span-5">
            <div class="box p-5">
                <h3 class="font-medium text-base mb-4 border-b border-slate-200/60 pb-3">User Information</h3>
                
                @if($testimonial->user)
                    <div class="mb-6">
                        <div class="flex items-center mb-3">
                            <i data-feather="user" class="w-4 h-4 text-slate-400 mr-2"></i>
                            <span class="text-sm">{{ $testimonial->user->name }}</span>
                        </div>
                        <div class="flex items-center mb-3">
                            <i data-feather="mail" class="w-4 h-4 text-slate-400 mr-2"></i>
                            <span class="text-sm">{{ $testimonial->user->email }}</span>
                        </div>
                        <div class="flex items-center mb-3">
                            <i data-feather="phone" class="w-4 h-4 text-slate-400 mr-2"></i>
                            <span class="text-sm">{{ $testimonial->user->phone ?? '-' }}</span>
                        </div>
                        <a href="{{ route('admin.users.show', $testimonial->user_id) }}" class="text-primary text-xs hover:underline mt-2 inline-block">
                            View Full Profile →
                        </a>
                    </div>

                    <h4 class="font-medium text-sm mt-6 mb-3 border-b border-slate-200/60 pb-2">Booking History ({{ count($userBookings) }})</h4>
                    <div class="overflow-y-auto pr-2" style="max-height: 350px;">
                        @forelse($userBookings as $b)
                            <div class="p-3 bg-slate-50 rounded border border-slate-200 mb-2">
                                <div class="flex justify-between font-medium text-xs mb-1">
                                    <span class="text-primary">{{ $b->booking_code }}</span>
                                    <span class="uppercase {{ $b->status === 'completed' ? 'text-success' : 'text-slate-500' }}">{{ $b->status }}</span>
                                </div>
                                <div class="text-slate-500 text-xs">{{ $b->booking_date->format('d M Y') }} - {{ $b->booking_time }}</div>
                            </div>
                        @empty
                            <div class="text-slate-500 text-xs italic">No booking history.</div>
                        @endforelse
                    </div>
                @else
                    <div class="text-slate-500 text-sm italic">This testimonial was added manually by Admin.</div>
                @endif
            </div>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.feather) feather.replace();
            setTimeout(() => { if (window.feather) feather.replace(); }, 100);
        });
    </script>
@endsection