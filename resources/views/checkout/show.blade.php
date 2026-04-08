<x-app-layout>

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-1.5 text-sm mb-6 text-slate-500">
        <a href="{{ route('courses.show', $course) }}" class="hover:text-indigo-600 transition">
            {{ \Illuminate\Support\Str::limit($course->title, 40) }}
        </a>
        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
        </svg>
        <span class="text-slate-800 font-medium">Checkout</span>
    </nav>

    <div class="grid lg:grid-cols-5 gap-8 max-w-5xl mx-auto">

        {{-- Payment form --}}
        <div class="lg:col-span-3 space-y-5">
            <div class="surface-card" data-aos="fade-up">
                <h1 class="text-2xl font-bold text-slate-900 mb-1">Complete Enrollment</h1>
                <p class="text-sm text-slate-500">Secure Stripe-style checkout (demo)</p>

                <div class="divider"></div>

                <h2 class="text-sm font-semibold text-slate-700 uppercase tracking-wider mb-4">Payment Details</h2>

                <div class="space-y-4">
                    <div>
                        <label class="field-label">Cardholder Name</label>
                        <input class="field" placeholder="Name on card" value="Test User">
                    </div>
                    <div>
                        <label class="field-label">Card Number</label>
                        <div class="relative">
                            <input class="field !pr-12" placeholder="1234 5678 9012 3456" value="4242 4242 4242 4242">
                            <div class="absolute right-3 top-1/2 -translate-y-1/2 flex gap-1">
                                <div class="h-5 w-7 rounded bg-blue-600 opacity-80"></div>
                                <div class="h-5 w-7 rounded bg-red-500 opacity-80"></div>
                            </div>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="field-label">Expiry Date</label>
                            <input class="field" placeholder="MM/YY" value="12/30">
                        </div>
                        <div>
                            <label class="field-label">CVC</label>
                            <input class="field" placeholder="123" value="123">
                        </div>
                    </div>
                </div>

                <div class="divider"></div>

                <form method="POST" action="{{ route('checkout.success', $course) }}">
                    @csrf
                    <button class="btn-primary w-full text-base !py-3.5">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        Pay PKR {{ number_format($course->price, 0) }} & Enroll
                    </button>
                </form>

                <div class="mt-4 flex items-center justify-center gap-2 text-xs text-slate-400">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                    256-bit SSL encryption · Demo mode — no real charge
                </div>
            </div>
        </div>

        {{-- Order summary --}}
        <div class="lg:col-span-2 space-y-4">
            <div class="surface-card sticky top-20" data-aos="fade-left">
                <h2 class="text-sm font-semibold text-slate-700 uppercase tracking-wider mb-4">Order Summary</h2>

                <div class="flex gap-4 mb-5">
                    <img src="{{ $course->thumbnail ?: 'https://picsum.photos/seed/'.$course->id.'/120/80' }}"
                         class="h-16 w-24 rounded-xl object-cover shrink-0" alt="">
                    <div>
                        <p class="font-semibold text-slate-800 text-sm leading-snug">{{ $course->title }}</p>
                        <p class="text-xs text-slate-500 mt-1">By {{ $course->lecturer_name ?: $course->manager->name }}</p>
                        <span class="badge-indigo mt-1.5">{{ $course->category->name }}</span>
                    </div>
                </div>

                <div class="space-y-2 text-sm border-t border-slate-100 pt-4">
                    <div class="flex justify-between text-slate-600">
                        <span>Course price</span>
                        <span>PKR {{ number_format($course->price, 0) }}</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Discount</span>
                        <span class="text-emerald-600">PKR 0</span>
                    </div>
                    <div class="flex justify-between font-bold text-slate-900 border-t border-slate-100 pt-2 text-base">
                        <span>Total</span>
                        <span>PKR {{ number_format($course->price, 0) }}</span>
                    </div>
                </div>

                <div class="mt-4 space-y-2 text-xs text-slate-500">
                    <div class="flex items-center gap-2">
                        <svg class="h-3.5 w-3.5 text-emerald-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        Full lifetime access
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="h-3.5 w-3.5 text-emerald-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        30-day satisfaction guarantee
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="h-3.5 w-3.5 text-emerald-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        Progress & quiz tracking
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
