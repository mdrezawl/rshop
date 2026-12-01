@php
    $globalFlashSale = \App\Models\FlashSale::active()->first();
    $endTimeStr = !empty($settings['end_time']) ? $settings['end_time'] : (optional($globalFlashSale)->end_time ? $globalFlashSale->end_time->toIso8601String() : null);
    $isExpired = false;
    if ($endTimeStr) {
        $endTime = \Carbon\Carbon::parse($endTimeStr);
        if ($endTime->isPast()) {
            $isExpired = true;
        }
    }
@endphp

@if(!$isExpired)
<div class="flash-deals-wrapper" id="flashDealsWrapper_{{ $section->id }}">
    <div class="section-header d-flex justify-content-between align-items-end mb-4">
        <div>
            <h2 class="section-title h3 fw-bold mb-1">{{ $section->title }}</h2>
            @if($section->subtitle)<p class="text-muted mb-0 small">{{ $section->subtitle }}</p>@endif
        </div>
        <div class="deal-timer d-flex gap-2 align-items-center" id="dealTimerHome_{{ $section->id }}" data-end-time="{{ $endTimeStr ? \Carbon\Carbon::parse($endTimeStr)->toIso8601String() : '' }}">
            <div class="timer-box bg-dark text-white p-2 rounded text-center" style="min-width: 45px;"><span class="h_val">00</span><br><small style="font-size: 0.6rem;">Hrs</small></div>
            <div class="timer-box bg-dark text-white p-2 rounded text-center" style="min-width: 45px;"><span class="m_val">00</span><br><small style="font-size: 0.6rem;">Min</small></div>
            <div class="timer-box bg-dark text-white p-2 rounded text-center" style="min-width: 45px;"><span class="s_val">00</span><br><small style="font-size: 0.6rem;">Sec</small></div>
        </div>
        <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">View All</a>
    </div>

    @php
        $dealProducts = $section->products;
        if ($dealProducts->isEmpty()) {
            if ($globalFlashSale) {
                $dealProducts = $globalFlashSale->products()->with(['images', 'seller'])->where('stock', '>', 0)->latest()->limit(8)->get();
            } else {
                $dealProducts = \App\Models\Product::where('stock', '>', 0)->whereNotNull('discount_price')->with(['images', 'seller'])->latest()->limit(8)->get();
            }
        }
    @endphp
    <div class="products-grid row g-3">
        @foreach($dealProducts as $p)
            <div class="col-6 col-md-4 col-lg-3">
                @include('partials.product-card', ['p' => $p])
            </div>
        @endforeach
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const timer = document.getElementById('dealTimerHome_{{ $section->id }}');
        const wrapper = document.getElementById('flashDealsWrapper_{{ $section->id }}');
        if (timer && timer.dataset.endTime) {
            const endTime = new Date(timer.dataset.endTime).getTime();
            const interval = setInterval(() => {
                const now = new Date().getTime();
                const diff = endTime - now;
                if (diff > 0) {
                    timer.querySelector('.h_val').innerText = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60)).toString().padStart(2, '0');
                    timer.querySelector('.m_val').innerText = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60)).toString().padStart(2, '0');
                    timer.querySelector('.s_val').innerText = Math.floor((diff % (1000 * 60)) / 1000).toString().padStart(2, '0');
                } else {
                    clearInterval(interval);
                    if (wrapper) {
                        wrapper.style.display = 'none';
                    }
                }
            }, 1000);
        }
    });
</script>
@endif
