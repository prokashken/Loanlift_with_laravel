<section class="partner-one">
    <div class="container-fluid">
        <div class="partner-slider-one">
            @forelse($partner_items as $item)
            <div class="partner-slider-one-item">
                <div class="partner-slider-logo">
                    <img src="{{asset('storage/'.$item->partner_logo)}}" alt="partner-logo" loading="lazy">
                </div>
            </div>
            @empty
            @endforelse
        </div>
    </div>
</section>