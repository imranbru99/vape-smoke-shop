@extends('layouts.app')

@section('title', 'Nimbuswick Smoke Co')
@section('meta_description', 'Portland vapor, glass, and accessories with SKU notes on every ticket — so restocks and age checks stay honest when the floor is busy.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Nimbuswick<br>Smoke Co</h1>
        <p>Portland vapor, glass, and accessories with SKU notes on every ticket — so restocks and age checks stay honest when the floor is busy.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Ask about stock</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse shop services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Nimbuswick handles vapor kits, e-liquid guidance, glassware, rolling supplies, device troubleshooting consults, and special-order holds for Portland adult shoppers.</p>
        <div class="grid-3">
            @foreach([
                ['device-kit-sale','Device Kit Sale','Kits with coil and charge notes saved.','https://images.unsplash.com/photo-1563298723-dcfebaa392e3?auto=format&fit=crop&w=1600&q=80'],
                ['glassware-sale','Glassware Sale','Case stock counted for honest shelves.','https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?auto=format&fit=crop&w=1600&q=80'],
                ['device-consult','Device Consult','Short floor help for setup and care.','https://images.unsplash.com/photo-1607619056574-7b8d3ee536b2?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Portland shops Nimbuswick</h2>
        <p class="lede">Retailers who treat age gates, coil guides, and inventory counts as craft — tracked in one ops stack.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Age-gated floor</h3>
                <p>ID checks and ticket notes keep adult retail compliance visible to staff.</p>
            </div>
            <div class="panel">
                <h3>Honest shelf counts</h3>
                <p>Filament inventory mirrors what is actually in the case — not a wish list.</p>
            </div>
            <div class="panel">
                <h3>Device know-how</h3>
                <p>Staff log coil and kit recommendations so repeat buyers get consistent advice.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Nimbuswick ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>186</strong> Open SKUs</div>
                    <div class="metric"><strong>$52k</strong> Month sales</div>
                    <div class="metric"><strong>24</strong> Hold tickets</div>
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
