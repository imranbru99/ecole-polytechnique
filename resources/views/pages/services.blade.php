@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Polytechspan offers Engineering Skills Diagnostic, Applied Analysis Coaching, Methods Survey Block, Saclay Lab Studio, Polytech Research Cohort, and Mentor Progress Review across Palaiseau, Saclay, Massy, Orsay & Paris Sud.</p>
        <div class="grid-3">
            @foreach([
                ['engineering-skills-diagnostic','Engineering Skills Diagnostic','https://images.unsplash.com/photo-1532012198187-7208654a7439?auto=format&fit=crop&w=1600&q=80'],
                ['applied-analysis-coaching','Applied Analysis Coaching','https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80'],
                ['methods-survey-block','Methods Survey Block','https://images.unsplash.com/photo-1560868782122-28d2b8a9f1e1?auto=format&fit=crop&w=1600&q=80'],
                ['saclay-lab-studio','Saclay Lab Studio','https://images.unsplash.com/photo-1577966543297-9c5a3d0a5c0e?auto=format&fit=crop&w=1600&q=80'],
                ['polytech-research-cohort','Polytech Research Cohort','https://images.unsplash.com/photo-1556761175-5973dc3718d1?auto=format&fit=crop&w=1600&q=80'],
                ['mentor-progress-review','Mentor Progress Review','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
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
