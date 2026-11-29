@extends('layouts.app')

@section('title', 'Fieldglass Bird Tours')
@section('meta_description', 'Tucson birdwatching with hotspot boards, migration windows, and lodge holds on one chart - not a checklist that loses the next dawn chorus call.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Fieldglass<br>Bird Tours</h1>
        <p>Tucson birdwatching with hotspot boards, migration windows, and lodge holds on one chart - not a checklist that loses the next dawn chorus call.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan a birding tour</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse birding services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Fieldglass provides birding tour briefs, migration desks, trail lodging stacks, species-list itineraries, optic pack routing, and field-week support across Southeast Arizona.</p>
        <div class="grid-3">
            @foreach([
                ['birding-tour-brief','Birding Tour Brief','Hotspots captured first.','https://images.unsplash.com/photo-1444464666168-49d633bdfa85?auto=format&fit=crop&w=1600&q=80'],
                ['migration-desk','Migration Desk','Dawn calls before trails.','https://images.unsplash.com/photo-1452195100299-4920be333f45?auto=format&fit=crop&w=1600&q=80'],
                ['species-list-itinerary','Species-List Itinerary','Target blocks with trail times.','https://images.unsplash.com/photo-1445307806294-bff7f67ee366?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Tucson birders choose Fieldglass</h2>
        <p class="lede">A birdwatching tour operator that treats hotspots, migration timing, and field-week support as one continuum birders can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Hotspot boards that stick</h3>
                <p>Target species and access notes live with the itinerary.</p>
            </div>
            <div class="panel">
                <h3>Migration windows that do not drift</h3>
                <p>Dawn call times sit beside lodge holds.</p>
            </div>
            <div class="panel">
                <h3>ERP-run birding ops</h3>
                <p>Itineraries, optic inventory, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Fieldglass ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>33</strong> Birding tours in pipeline</div>
                    <div class="metric"><strong>$176k</strong> Booking pipeline</div>
                    <div class="metric"><strong>13</strong> Open brief slots</div>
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
