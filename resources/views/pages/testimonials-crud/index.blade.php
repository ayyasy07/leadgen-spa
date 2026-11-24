@extends('../layout/' . $layout)
@section('subhead')
    <title>Testimonials - Icewall</title>
@endsection
@section('subcontent')
    <h2 class="intro-y text-lg font-medium mt-10">Testimonials</h2>
    <div class="grid grid-cols-12 gap-6 mt-5">
        <div class="intro-y col-span-12 flex flex-wrap sm:flex-nowrap items-center mt-2 gap-2">
            <div class="hidden md:block text-slate-500">Total: <span class="font-medium">{{ $testimonials->count() }}</span></div>
            <div class="mx-auto"></div>
            <a href="{{ route('admin.testimonials.create') }}" class="btn btn-primary shadow-md"><i data-feather="plus" class="w-4 h-4 mr-1"></i> Add Testimonial</a>
        </div>
        @if(session('success'))
            <div class="intro-y col-span-12"><div class="alert alert-success show mb-2 flex items-center"><i data-feather="check-circle" class="w-4 h-4 mr-2"></i> {{ session('success') }}</div></div>
        @endif
        <div class="intro-y col-span-12 overflow-auto lg:overflow-visible">
            <table class="table table-report -mt-2">
                <thead>
                    <tr>
                        <th class="whitespace-nowrap">CUSTOMER</th>
                        <th class="text-center whitespace-nowrap">RATING</th>
                        <th class="whitespace-nowrap">MESSAGE</th>
                        <th class="text-center whitespace-nowrap">STATUS</th>
                        <th class="text-center whitespace-nowrap">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($testimonials as $t)
                        <tr class="intro-x">
                            <td>
                                <div class="flex items-center">
                                    <div class="w-10 h-10 rounded-full flex items-center justify-center text-white font-bold text-sm flex-none" style="background:linear-gradient(135deg,#3b82f6,#2563eb);">{{ strtoupper(substr($t->name, 0, 1)) }}</div>
                                    <div class="ml-3 min-w-0">
                                        <span class="font-medium whitespace-nowrap">{{ $t->name }}</span>
                                        <div class="text-slate-500 text-xs whitespace-nowrap mt-0.5">{{ $t->role ?? 'Customer' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center whitespace-nowrap">
                                <div class="flex items-center justify-center">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i data-feather="star" class="w-4 h-4" style="{{ $i <= $t->rating ? 'fill:#fbbf24;stroke:#fbbf24;' : 'fill:#e2e8f0;stroke:#e2e8f0;' }}"></i>
                                    @endfor
                                </div>
                            </td>
                            <td><div class="text-slate-600 text-sm leading-relaxed" style="max-width:350px;">{{ Str::limit($t->message, 80) }}</div></td>
                            <td class="w-40 text-center">
                                @if($t->is_active)
                                    <span class="px-2 py-1 rounded text-xs font-medium bg-success text-white">Published</span>
                                @else
                                    <span class="px-2 py-1 rounded text-xs font-medium bg-slate-500 text-white">Hidden</span>
                                @endif
                            </td>
                            <td class="table-report__action w-48">
                                <div class="flex justify-center items-center gap-3">
                                    <a class="flex items-center text-primary" href="{{ route('admin.testimonials.show', $t) }}"><i data-feather="eye" class="w-4 h-4 mr-1"></i> View</a>
                                    <a class="flex items-center text-success" href="{{ route('admin.testimonials.edit', $t) }}"><i data-feather="edit" class="w-4 h-4 mr-1"></i> Edit</a>
                                    <form action="{{ route('admin.testimonials.destroy', $t) }}" method="POST" onsubmit="return confirm('Delete this?')">@csrf @method('DELETE')<button class="flex items-center text-danger"><i data-feather="trash-2" class="w-4 h-4 mr-1"></i> Delete</button></form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <script>document.addEventListener('DOMContentLoaded', function () { if (window.feather) feather.replace(); setTimeout(() => { if (window.feather) feather.replace(); }, 100); });</script>
@endsection