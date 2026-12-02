@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Indesignwell offers Industrial Design Skills Diagnostic, Materials & CAD Coaching, Design Brief Literacy Block, Woodward Ave Maker Lab, Industrial Design Cohort, and Studio Lead Progress Review across Detroit, Midtown, Corktown, Hamtramck & Metro Detroit.</p>
        <div class="grid-3">
            @foreach([
                ['industrial-design-skills-diagnostic','Industrial Design Skills Diagnostic','https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1600&q=80'],
                ['materials-cad-coaching','Materials & CAD Coaching','https://images.unsplash.com/photo-1565797666148-4dd9a0bc7de8?auto=format&fit=crop&w=1600&q=80'],
                ['design-brief-literacy-block','Design Brief Literacy Block','https://images.unsplash.com/photo-1504328345606-55828a4ac5d4?auto=format&fit=crop&w=1600&q=80'],
                ['woodward-ave-maker-lab','Woodward Ave Maker Lab','https://images.unsplash.com/photo-1582719478250-f89fa3915fbb?auto=format&fit=crop&w=1600&q=80'],
                ['industrial-design-cohort','Industrial Design Cohort','https://images.unsplash.com/photo-1573164713704-8395c97db3c7?auto=format&fit=crop&w=1600&q=80'],
                ['studio-lead-progress-review','Studio Lead Progress Review','https://images.unsplash.com/photo-1517245380407-10de1393bdab?auto=format&fit=crop&w=1600&q=80'],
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
