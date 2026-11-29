@extends('layouts.app')

@section('title', 'Selenveil MediSpa Hotels')
@section('meta_description', 'Scottsdale medical spa hotels with treatment boards, suite windows, and recovery holds on one chart - not a spa brochure that loses the next clinician-aligned wing.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Selenveil<br>MediSpa Hotels</h1>
        <p>Scottsdale medical spa hotels with treatment boards, suite windows, and recovery holds on one chart - not a spa brochure that loses the next clinician-aligned wing.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Match a medi-spa hotel</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse spa hotel services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Selenveil provides intake briefs, treatment-match desks, spa itinerary stacks, recovery lodging logistics, protocol packet routing, and stay-week support across Scottsdale medical spa hotel corridors.</p>
        <div class="grid-3">
            @foreach([
                ['intake-brief','Intake Brief','Hotels and treatments first.','https://images.unsplash.com/photo-1559827260-dc66d52bef19?auto=format&fit=crop&w=1600&q=80'],
                ['treatment-match-desk','Treatment Match Desk','Treatment notes before deposits.','https://images.unsplash.com/photo-1543589077-47d81606c1bf?auto=format&fit=crop&w=1600&q=80'],
                ['spa-itinerary','Spa Itinerary','Days through last checkout close.','https://images.unsplash.com/photo-1570168007204-dfb528c6958f?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Scottsdale travelers choose Selenveil</h2>
        <p class="lede">A medical spa hotel desk that treats intake briefs, treatment desks, and recovery lodging as one continuum guests can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Treatment boards that stick</h3>
                <p>Suite notes and clinician windows live with the stay.</p>
            </div>
            <div class="panel">
                <h3>Suite windows that do not drift</h3>
                <p>Travel holds sit beside spa-hotel maps.</p>
            </div>
            <div class="panel">
                <h3>ERP-run medi-spa ops</h3>
                <p>Stays, kit packs, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Selenveil ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>22</strong> Medi-spa stays in pipeline</div>
                    <div class="metric"><strong>$980k</strong> Booking pipeline</div>
                    <div class="metric"><strong>14</strong> Open intake slots</div>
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
