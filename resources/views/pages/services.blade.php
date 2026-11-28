@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Lumenarch Studio provides residential design, ADU architecture, light commercial interiors, permit support, construction administration, and feasibility studies across Seattle and the Eastside.</p>
        <div class="grid-3">
            @foreach([
                ['residential-design','Residential Design','https://images.unsplash.com/photo-1487958449943-2429e8be8624?auto=format&fit=crop&w=1600&q=80'],
                ['adu-architecture','ADU Architecture','https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1600&q=80'],
                ['light-commercial','Light Commercial','https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1600&q=80'],
                ['permit-support','Permit Support','https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1600&q=80'],
                ['construction-admin','Construction Admin','https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=1600&q=80'],
                ['feasibility-study','Feasibility Study','https://images.unsplash.com/photo-1600047509807-ba8f99d2cd00?auto=format&fit=crop&w=1600&q=80'],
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
