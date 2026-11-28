@extends('layouts.app')

@section('title', 'Periolight Periodontics')
@section('meta_description', 'Periodontal therapy for Portland — pocket charting, regenerative options, and maintenance recalls with ERP clarity from consult to soft-tissue check.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Periolight<br>Periodontics</h1>
        <p>Periodontal therapy for Portland — pocket charting, regenerative options, and maintenance recalls with ERP clarity from consult to soft-tissue check.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a perio consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore gum therapies</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Periolight offers periodontal consults, scaling & root planing, regenerative surgery, soft-tissue grafts, implant site prep, and perio maintenance across greater Portland.</p>
        <div class="grid-3">
            @foreach([
                ['perio-consult','Perio Consult','Chart-driven staging and plans.','https://images.unsplash.com/photo-1606811971618-4486d14f3f99?auto=format&fit=crop&w=1600&q=80'],
                ['scaling-root-planing','SRP Therapy','Pocket maps that guide re-eval.','https://images.unsplash.com/photo-1609840114035-3c981b782dfe?auto=format&fit=crop&w=1600&q=80'],
                ['perio-maintenance','Maintenance','Intervals that stick with referrals.','https://images.unsplash.com/photo-1588776814546-daab30f310ce?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why PDX dentists refer to Periolight</h2>
        <p class="lede">A perio team that treats pocket charts, regenerative materials, and maintenance intervals as one living record.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Chart-driven therapy</h3>
                <p>Probing depths and bleeding points guide staging — not guesswork.</p>
            </div>
            <div class="panel">
                <h3>Regen materials tracked</h3>
                <p>Membranes and grafts stay linked to the surgical job.</p>
            </div>
            <div class="panel">
                <h3>Maintenance that returns</h3>
                <p>Perio recalls sync with referring hygiene schedules.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Periolight ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>132</strong> Active perio charts</div>
                    <div class="metric"><strong>$145k</strong> Pipeline</div>
                    <div class="metric"><strong>37</strong> Maint due</div>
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
