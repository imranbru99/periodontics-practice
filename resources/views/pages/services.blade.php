@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Periolight offers periodontal consults, scaling & root planing, regenerative surgery, soft-tissue grafts, implant site prep, and perio maintenance across greater Portland.</p>
        <div class="grid-3">
            @foreach([
                ['perio-consult','Periodontal Consult','https://images.unsplash.com/photo-1606811971618-4486d14f3f99?auto=format&fit=crop&w=1600&q=80'],
                ['scaling-root-planing','Scaling & Root Planing','https://images.unsplash.com/photo-1609840114035-3c981b782dfe?auto=format&fit=crop&w=1600&q=80'],
                ['regenerative-surgery','Regenerative Surgery','https://images.unsplash.com/photo-1588776814546-daab30f310ce?auto=format&fit=crop&w=1600&q=80'],
                ['soft-tissue-graft','Soft-Tissue Graft','https://images.unsplash.com/photo-1593022356769-11c25a8b4f1b?auto=format&fit=crop&w=1600&q=80'],
                ['implant-site-prep','Implant Site Prep','https://images.unsplash.com/photo-1629909615184-74f495363b67?auto=format&fit=crop&w=1600&q=80'],
                ['perio-maintenance','Perio Maintenance','https://images.unsplash.com/photo-1609137144813-7d9921338f24?auto=format&fit=crop&w=1600&q=80'],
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
