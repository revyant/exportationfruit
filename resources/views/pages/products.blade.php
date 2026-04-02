@extends('layouts.app')

@section('title', 'Products')

@section('content')
    <section class="hero" style="padding-bottom: 40px;">
        <div class="container split-section" style="align-items: center;">
            <div>
                <span class="section-eyebrow">Our product range</span>
                <h1 style="max-width: 760px;">
                    Processed fruit products for industrial buyers and international trade.
                </h1>
                <p class="section-text" style="margin-top: 18px; max-width: 680px;">
                    Tredla Foods Co. supplies processed fruit products for importers, distributors,
                    food manufacturers, and beverage companies seeking dependable sourcing and
                    export-ready supply.
                </p>

                <div class="hero-buttons" style="margin-top: 28px;">
                    <a href="/contact" class="btn btn-primary">Request Product Information</a>
                    <a href="#categories" class="btn btn-secondary">Browse Categories</a>
                </div>
            </div>

            <div class="image-panel" style="
                min-height: 420px;
                background-image:
                    linear-gradient(180deg, rgba(24,57,43,0.10), rgba(24,57,43,0.25)),
                    url('https://images.unsplash.com/photo-1572441710534-6803c3d9c0c0?auto=format&fit=crop&w=1400&q=80');
                background-size: cover;
                background-position: center;
            "></div>
        </div>
    </section>

    <section id="categories" class="soft-section section-glow">
        <div class="container">
            <span class="section-eyebrow">Categories</span>
            <h2 class="section-title">Core product categories we supply.</h2>
            <p class="section-text">
                Our portfolio is built around processed fruit products that support
                commercial, industrial, and distribution requirements across international markets.
            </p>
        </div>
    </section>

    <section>
        <div class="container split-section">
            <div class="image-panel" style="
                min-height: 380px;
                background-image:
                    linear-gradient(180deg, rgba(24,57,43,0.08), rgba(24,57,43,0.18)),
                    url('https://images.unsplash.com/photo-1604908176997-4316d7f13df9?auto=format&fit=crop&w=1200&q=80');
                background-size: cover;
                background-position: center;
            "></div>

            <div>
                <span class="section-eyebrow">01</span>
                <h2 class="section-title">Frozen Fruits</h2>
                <p class="section-text">
                    We supply high-quality frozen fruit products designed for long shelf life,
                    practical storage, and efficient distribution. Frozen fruit solutions are ideal
                    for buyers who require dependable availability and commercial flexibility.
                </p>

                <div class="feature-list" style="margin-top: 28px;">
                    <div class="feature-item">
                        <h3>Longer storage potential</h3>
                        <p>Suitable for supply chains that require stable inventory handling.</p>
                    </div>
                    <div class="feature-item">
                        <h3>Reliable product consistency</h3>
                        <p>Prepared to support repeated industrial and commercial use.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="soft-section">
        <div class="container split-section">
            <div>
                <span class="section-eyebrow">02</span>
                <h2 class="section-title">Juice Concentrates</h2>
                <p class="section-text">
                    Our juice concentrates are suitable for beverage production,
                    industrial processing, and large-scale commercial use. This category
                    supports businesses that require fruit-based inputs with practical
                    logistics and dependable sourcing.
                </p>

                <div class="feature-list" style="margin-top: 28px;">
                    <div class="feature-item">
                        <h3>Beverage-ready applications</h3>
                        <p>Designed for juice and drink production requirements.</p>
                    </div>
                    <div class="feature-item">
                        <h3>Industrial suitability</h3>
                        <p>Adapted for manufacturers and commercial buyers.</p>
                    </div>
                </div>
            </div>

            <div class="image-panel" style="
                min-height: 380px;
                background-image:
                    linear-gradient(180deg, rgba(24,57,43,0.08), rgba(24,57,43,0.18)),
                    url('https://images.unsplash.com/photo-1553279768-865429fa0078?auto=format&fit=crop&w=1200&q=80');
                background-size: cover;
                background-position: center;
            "></div>
        </div>
    </section>

    <section>
        <div class="container split-section">
            <div class="image-panel" style="
                min-height: 380px;
                background-image:
                    linear-gradient(180deg, rgba(24,57,43,0.08), rgba(24,57,43,0.18)),
                    url('https://images.unsplash.com/photo-1585238342028-9663c3dca5c3?auto=format&fit=crop&w=1200&q=80');
                background-size: cover;
                background-position: center;
            "></div>

            <div>
                <span class="section-eyebrow">03</span>
                <h2 class="section-title">Purées & Pulps</h2>
                <p class="section-text">
                    Fruit purées and pulps support a broad range of food manufacturing needs,
                    including ingredient sourcing for desserts, bakery products, fillings,
                    sauces, and other processed applications.
                </p>

                <div class="feature-list" style="margin-top: 28px;">
                    <div class="feature-item">
                        <h3>Broad manufacturing use</h3>
                        <p>Relevant for multiple food industry applications and formulations.</p>
                    </div>
                    <div class="feature-item">
                        <h3>Commercial sourcing support</h3>
                        <p>Suitable for importers and buyers requiring dependable supply.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="soft-section section-glow">
        <div class="container">
            <span class="section-eyebrow">Industries we support</span>
            <h2 class="section-title">Built for business-to-business supply.</h2>
            <p class="section-text">
                Our product categories are suited to commercial buyers looking for practical,
                scalable, and internationally tradable fruit-based solutions.
            </p>

            <div class="cards" style="margin-top: 42px;">
                <div class="card">
                    <div class="card-body">
                        <h3>Importers & distributors</h3>
                        <p>
                            Supporting trade businesses that require reliable sourcing,
                            organized supply, and international product movement.
                        </p>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h3>Food manufacturers</h3>
                        <p>
                            Supplying processed fruit inputs for product development,
                            manufacturing, and industrial processing.
                        </p>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h3>Beverage companies</h3>
                        <p>
                            Providing concentrate and fruit-based solutions for juice
                            and beverage production environments.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="container">
            <div class="cta-box">
                <h2>Looking for the right processed fruit product for your market?</h2>
                <p>
                    Contact Tredla Foods Co. to discuss product categories, availability,
                    and sourcing options tailored to your business requirements.
                </p>
                <a href="/contact" class="btn btn-secondary">Contact Our Team</a>
            </div>
        </div>
    </section>
@endsection
