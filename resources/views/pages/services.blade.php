@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Scorevault offers SAT Diagnostic Path, Math Section Drills, Reading & Writing Lab, Timed Practice Lab, Essay Strategy Workshop, Score Planning Session across Princeton, West Windsor, Lawrenceville, Hopewell & Mercer County.</p>
        <div class="grid-3">
            @foreach([
                ['sat-diagnostic-path','SAT Diagnostic Path','https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1600&q=80'],
                ['math-section-drills','Math Section Drills','https://images.unsplash.com/photo-14565130808-6b8e2ab76c76?auto=format&fit=crop&w=1600&q=80'],
                ['reading-writing-lab','Reading & Writing Lab','https://images.unsplash.com/photo-1488190211105-8b0e65b80b4e?auto=format&fit=crop&w=1600&q=80'],
                ['timed-practice-lab','Timed Practice Lab','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
                ['essay-strategy-workshop','Essay Strategy Workshop','https://images.unsplash.com/photo-1606326608606-aa0b62935f2b?auto=format&fit=crop&w=1600&q=80'],
                ['score-planning-session','Score Planning Session','https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1600&q=80'],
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
