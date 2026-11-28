@extends('layouts.app')

@section('title', 'Lumenarch Studio')
@section('meta_description', 'Seattle architecture for daylight-first homes and light commercial spaces — programming, permits, and construction administration tracked so owners see progress on drawings, not just mood boards.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Lumenarch<br>Studio</h1>
        <p>Seattle architecture for daylight-first homes and light commercial spaces — programming, permits, and construction administration tracked so owners see progress on drawings, not just mood boards.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a design consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore architecture services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Lumenarch Studio provides residential design, ADU architecture, light commercial interiors, permit support, construction administration, and feasibility studies across Seattle and the Eastside.</p>
        <div class="grid-3">
            @foreach([
                ['residential-design','Residential Design','Programming through construction documents.','https://images.unsplash.com/photo-1487958449943-2429e8be8624?auto=format&fit=crop&w=1600&q=80'],
                ['adu-architecture','ADU Architecture','Zoning-aware accessory dwellings.','https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1600&q=80'],
                ['construction-admin','Construction Admin','Site visits with RFI tracking.','https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Seattle owners choose Lumenarch</h2>
        <p class="lede">Architects who treat programming, permit comments, and CA notes as one documented project — not a pile of unmarked PDFs.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Daylight-first programming</h3>
                <p>We study orientation and views before floor plans freeze.</p>
            </div>
            <div class="panel">
                <h3>Permit-aware drawings</h3>
                <p>Comment responses and revision sets live on the project card.</p>
            </div>
            <div class="panel">
                <h3>ERP-run CA</h3>
                <p>Site visits, RFIs, and invoices share one timeline from SD to closeout.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Lumenarch ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>8</strong> Active projects</div>
                    <div class="metric"><strong>$520k</strong> Design fees</div>
                    <div class="metric"><strong>5</strong> In CA</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
