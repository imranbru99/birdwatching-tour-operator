@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Fieldglass provides birding tour briefs, migration desks, trail lodging stacks, species-list itineraries, optic pack routing, and field-week support across Southeast Arizona.</p>
        <div class="grid-3">
            @foreach([
                ['birding-tour-brief','Birding Tour Brief','https://images.unsplash.com/photo-1444464666168-49d633bdfa85?auto=format&fit=crop&w=1600&q=80'],
                ['migration-desk','Migration Desk','https://images.unsplash.com/photo-1452195100299-4920be333f45?auto=format&fit=crop&w=1600&q=80'],
                ['trail-lodging-stack','Trail Lodging Stack','https://images.unsplash.com/photo-1445307806294-bff7f67ee366?auto=format&fit=crop&w=1600&q=80'],
                ['species-list-itinerary','Species-List Itinerary','https://images.unsplash.com/photo-1416339306562-f3b750036b5c?auto=format&fit=crop&w=1600&q=80'],
                ['optic-pack-routing','Optic Pack Routing','https://images.unsplash.com/photo-1427504497887-31862cef1f4a?auto=format&fit=crop&w=1600&q=80'],
                ['field-week-support','Field-Week Support','https://images.unsplash.com/photo-1434030219089-0b0ac31eec0d?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
