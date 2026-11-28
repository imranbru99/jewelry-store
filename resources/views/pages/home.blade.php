@extends('layouts.app')

@section('title', 'Facetline Jewelers')
@section('meta_description', 'Custom settings, careful repairs, and documentation-ready pieces for Austin milestones — an atelier that tracks stones, tickets, and invoices with calm precision.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Facetline<br>Jewelers</h1>
        <p>Custom settings, careful repairs, and documentation-ready pieces for Austin milestones — an atelier that tracks stones, tickets, and invoices with calm precision.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a design consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore jewelry services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Facetline designs custom rings, repairs fine jewelry, offers resizing and polishing, and supports appraisal documentation across metro Austin.</p>
        <div class="grid-3">
            @foreach([
                ['custom-design','Custom Design','Settings built to your brief.','https://images.unsplash.com/photo-1605100804763-247f67b3557e?auto=format&fit=crop&w=1600&q=80'],
                ['jewelry-repair','Repair','Prongs, chains, and clasps.','https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?auto=format&fit=crop&w=1600&q=80'],
                ['heirloom-restyle','Heirloom Restyle','Family stones, wearable again.','https://images.unsplash.com/photo-1617038260897-41a1f14a8ca0?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Austin trusts Facetline</h2>
        <p class="lede">Jewelers who treat stone paperwork and repair notes as part of the piece — not a drawer full of mystery bags.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Documented stones</h3>
                <p>Specs and photos live on the job file for insurance and heirlooms.</p>
            </div>
            <div class="panel">
                <h3>Repair with care</h3>
                <p>Prongs, chains, and resizing ticketed with metal notes.</p>
            </div>
            <div class="panel">
                <h3>ERP-run atelier</h3>
                <p>Custom jobs, inventory, and invoices stay in one stack.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Facetline ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>64</strong> Active tickets</div>
                    <div class="metric"><strong>$128k</strong> Pipeline</div>
                    <div class="metric"><strong>210</strong> SKUs</div>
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
