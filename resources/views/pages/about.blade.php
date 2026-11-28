@extends('layouts.app')

@section('title', 'About')

@section('content')
<section class="page-hero">
    <div class="wrap">
        <div class="eyebrow">About</div>
        <h1 style="font-family:var(--font-display);font-size:clamp(2rem,4vw,3.2rem);margin:.4rem 0 .75rem">Built for Front Range foundations</h1>
        <p class="lede" style="margin:0">ClearVault Radon Systems is a Denver-area radon testing and mitigation team specializing in soil-gas control, crawl-space sealing, active depressurization, and certified retesting for mountain-metro homes.</p>
    </div>
</section>
<section class="section">
    <div class="wrap grid-2" style="align-items:center">
        <img src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1200&q=80" alt="Colorado Front Range mountains" style="border-radius:1.25rem;width:100%">
        <div>
            <h2>Our approach</h2>
            <p class="lede">Colorado’s granite and uranium-bearing soils make radon a year-round issue — not just a winter surprise. We start with how your home sits on the ground: slab, crawl, or combination — then measure pressure, map entry paths, and design suction that actually moves soil gas.</p>
            <p class="lede">Technicians are employed, not gig-matched. That means consistent pipe routing, quiet exterior fans, sealed penetrations, and a photo-backed report before we leave the driveway.</p>
        </div>
    </div>
</section>
@endsection
