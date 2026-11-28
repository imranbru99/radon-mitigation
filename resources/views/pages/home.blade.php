@extends('layouts.app')

@section('title', 'ClearVault Radon Systems')
@section('meta_description', 'Denver Front Range radon testing, sub-slab depressurization, crawl-space mitigation, and certified post-mitigation retesting.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <div class="eyebrow" style="color:var(--signal);margin-bottom:.6rem;">Denver · Front Range</div>
        <h1>ClearVault Radon Systems</h1>
        <p>Measure the invisible. Mitigate with engineered airflow. We test, design, and install radon systems that bring Colorado homes under EPA action levels — with photo-backed reports.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Schedule a test</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services we perform</h2>
        <p class="lede">From short-term charcoal canisters to active soil depressurization and new-construction radon-ready piping — every job is logged in our ERP.</p>
        <div class="grid-3">
            @foreach([
                ['radon-testing','Radon Testing','Short- and long-term tests with lab-backed pCi/L results.','https://images.unsplash.com/photo-1576086213369-97a306d36557?auto=format&fit=crop&w=1200&q=80'],
                ['sub-slab-depressurization','Sub-Slab Systems','Active soil depressurization under slabs and foundations.','https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?auto=format&fit=crop&w=1200&q=80'],
                ['crawl-space-mitigation','Crawl Space Mitigation','Sealed membranes, suction points, and continuous fans.','https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=1200&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why ClearVault</h2>
        <p class="lede">A Front Range team that treats geology, foundation type, and HVAC pressure as one system — not a generic fan on a pipe.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>EPA-aligned targets</h3>
                <p>We design to bring living areas under 4.0 pCi/L — and aim lower when the soil and slab allow.</p>
            </div>
            <div class="panel">
                <h3>Post-mitigation proof</h3>
                <p>Every install includes retesting windows and a clear before/after report for buyers, sellers, and lenders.</p>
            </div>
            <div class="panel">
                <h3>ERP-run crews</h3>
                <p>Jobs, fan inventory, appointments, and invoices live in one stack — fewer missed real-estate deadlines.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the ClearVault ERP used to schedule tests, track mitigation SKUs, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>28</strong> Active jobs</div>
                    <div class="metric"><strong>$94k</strong> Pipeline</div>
                    <div class="metric"><strong>19</strong> Retests due</div>
                </div>
                <div class="bars">
                    <span style="height:40%"></span><span style="height:65%"></span><span style="height:50%"></span>
                    <span style="height:80%"></span><span style="height:55%"></span><span style="height:90%"></span>
                    <span style="height:70%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & contact inbox</li>
                    <li>Jobs / mitigation projects</li>
                    <li>Fans & piping inventory</li>
                    <li>Invoices & payments</li>
                    <li>AI Studio content tools</li>
                </ul>
                <a class="btn btn-primary" href="/admin" style="margin-top:1rem">Open admin login</a>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes on safer indoor air and Colorado radon geology.</p>
        <div class="grid-3">
            @forelse($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}" style="display:block;overflow:hidden;padding:0">
                    <img src="{{ $post->cover_image }}" alt="{{ $post->title }}" style="width:100%;aspect-ratio:16/10;object-fit:cover">
                    <div style="padding:1.1rem 1.2rem 1.3rem">
                        <h3 style="margin:0 0 .4rem;font-family:var(--font-display);font-size:1.15rem">{{ $post->title }}</h3>
                        <p style="margin:0;color:var(--steel);font-size:.95rem">{{ $post->excerpt }}</p>
                    </div>
                </a>
            @empty
                <p>Journal posts appear after seeding.</p>
            @endforelse
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap panel" style="text-align:center;background:linear-gradient(145deg,#d4eceb,#eef4f6 45%,#fff3d6)">
        <h2 style="margin-top:0">Ready to know your pCi/L?</h2>
        <p class="lede" style="margin-inline:auto">Book a test or mitigation consult. We’ll map suction points, fans, and a clear written plan.</p>
        <a class="btn btn-primary" href="{{ route('contact') }}">Contact ClearVault</a>
    </div>
</section>
@endsection
