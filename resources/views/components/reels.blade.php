@php
    $reels = \App\Models\Reel::latest('id')->take(\App\Models\Reel::MAX_REELS)->get();
@endphp

@if ($reels->isNotEmpty())
    <section class="section" id="reels">
        <div class="wrap">
            <h2 class="title">Reels</h2>
            <div style="display:flex;gap:20px;overflow-x:auto;scroll-snap-type:x mandatory;padding-bottom:12px">
                @foreach ($reels as $reel)
                    <figure style="flex:0 0 250px;margin:0;scroll-snap-align:start">
                        {{-- #t=0.1 shows the first frame without downloading the whole video --}}
                        <video src="{{ asset('storage/' . $reel->video_path) }}#t=0.1" controls playsinline loop preload="metadata"
                            onplay="document.querySelectorAll('#reels video').forEach(v => v !== this && v.pause())"
                            style="width:100%;aspect-ratio:9/16;object-fit:cover;border-radius:12px;background:#000"></video>
                        @if ($reel->title)
                            <figcaption style="margin-top:8px">{{ $reel->title }}</figcaption>
                        @endif
                    </figure>
                @endforeach
            </div>
        </div>
    </section>
@endif
