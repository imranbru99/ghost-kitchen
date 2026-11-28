@extends('layouts.app')

@section('title', 'Dispatchoven Kitchen')
@section('meta_description', 'Virtual brands, shared line capacity, and courier handoffs for Chicago delivery — ticket times and packaging SKUs tracked like a kitchen that never opens a dining room.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Dispatchoven<br>Kitchen</h1>
        <p>Virtual brands, shared line capacity, and courier handoffs for Chicago delivery — ticket times and packaging SKUs tracked like a kitchen that never opens a dining room.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Launch a virtual brand</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View kitchen services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Dispatchoven runs virtual brand launches, shared-line production, packaging ops, courier coordination, menu R&D, and multi-brand inventory across Chicago delivery zones.</p>
        <div class="grid-3">
            @foreach([
                ['virtual-brand-launch','Virtual Brand Launch','Concept-to-live menus on shared lines.','https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=1600&q=80'],
                ['shared-line-production','Shared Line Production','Ticket SLAs across brands.','https://images.unsplash.com/photo-1577219491135-ce391730fb2c?auto=format&fit=crop&w=1600&q=80'],
                ['courier-coordination','Courier Coordination','Handoff windows with bag-check logs.','https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Chicago brands cook at Dispatchoven</h2>
        <p class="lede">A ghost kitchen that treats line capacity, packaging, and courier SLAs as one system — not three apps and a whiteboard.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Shared line clarity</h3>
                <p>Brand menus map to station capacity so peak tickets do not collide.</p>
            </div>
            <div class="panel">
                <h3>Courier SLA tracking</h3>
                <p>Handoff windows and bag checks live on the order record.</p>
            </div>
            <div class="panel">
                <h3>ERP-run inventory</h3>
                <p>Proteins, packaging, and virtual SKUs stay visible across brands.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Dispatchoven ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>7</strong> Live brands</div>
                    <div class="metric"><strong>$186k</strong> Pipeline</div>
                    <div class="metric"><strong>92</strong> Avg tickets/night</div>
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
