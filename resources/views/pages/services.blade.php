@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Otaspans offers Officer Candidate Skills Diagnostic, Leadership Methods Coaching, Doctrine Review Block, St. Thomas Mount Lab Studio, Short-Service Commission Cohort, and Training Command Progress Review across Chennai, St. Thomas Mount, Guindy, Tambaram & Chennai Metro.</p>
        <div class="grid-3">
            @foreach([
                ['officer-candidate-skills-diagnostic','Officer Candidate Skills Diagnostic','https://images.unsplash.com/photo-1523050854053-8deb96d68b7a?auto=format&fit=crop&w=1600&q=80'],
                ['leadership-methods-coaching','Leadership Methods Coaching','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
                ['doctrine-review-block','Doctrine Review Block','https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1600&q=80'],
                ['st-thomas-mount-lab-studio','St. Thomas Mount Lab Studio','https://images.unsplash.com/photo-1556761175-5973dc3718d1?auto=format&fit=crop&w=1600&q=80'],
                ['short-service-commission-cohort','Short-Service Commission Cohort','https://images.unsplash.com/photo-1516321318823-688fb6bea4d6?auto=format&fit=crop&w=1600&q=80'],
                ['training-command-progress-review','Training Command Progress Review','https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80'],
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
