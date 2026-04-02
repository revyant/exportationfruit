@extends('layouts.app')

@section('title', 'About')

@section('content')
    <section class="hero" style="padding-bottom: 40px;">
        <div class="container" style="max-width: 900px;">
            <span class="section-eyebrow">About us</span>
            <h1>Focused on reliable trade and long-term partnerships.</h1>
            <p class="section-text" style="margin-top: 18px;">
                Tredla Foods Co. operates in the international trade of processed fruit products,
                supplying importers, distributors, and food industry businesses across global markets.
                Our approach is built on consistency, clear communication, and practical sourcing.
            </p>
        </div>
    </section>

    <section>
        <div class="container split-section">
            <div>
                <span class="section-eyebrow">Our approach</span>
                <h2 class="section-title">Built around consistency and professionalism.</h2>
                <p class="section-text">
                    We understand that international trade requires reliability at every step.
                    From sourcing to delivery, our focus is on maintaining product consistency,
                    efficient coordination, and long-term business relationships.
                </p>
            </div>

            <div class="image-panel" style="
                min-height: 400px;
                background-image:
                    linear-gradient(180deg, rgba(24,57,43,0.08), rgba(24,57,43,0.2)),
                    url('https://images.unsplash.com/photo-1559526324-593bc073d938?auto=format&fit=crop&w=1200&q=80');
                background-size: cover;
                background-position: center;
            "></div>
        </div>
    </section>

    <section class="soft-section section-glow">
        <div class="container">
            <span class="section-eyebrow">What defines us</span>
            <h2 class="section-title">A business built on practical trade values.</h2>

            <div class="cards" style="margin-top: 40px;">
                <div class="card">
                    <div class="card-body">
                        <h3>Reliability</h3>
                        <p>
                            We focus on consistent supply and dependable coordination
                            across international markets.
                        </p>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h3>Long-term partnerships</h3>
                        <p>
                            Our goal is to build sustainable business relationships
                            with clients and suppliers.
                        </p>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h3>Clear communication</h3>
                        <p>
                            We prioritize transparency and efficiency in all stages
                            of the trading process.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="container split-section">
            <div class="image-panel" style="
                min-height: 400px;
                background-image:
                    linear-gradient(180deg, rgba(24,57,43,0.08), rgba(24,57,43,0.2)),
                    url('https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=1200&q=80');
                background-size: cover;
                background-position: center;
            "></div>

            <div>
                <span class="section-eyebrow">Market focus</span>
                <h2 class="section-title">Serving international markets with a European focus.</h2>
                <p class="section-text">
                    Tredla Foods Co. operates across international markets, with a strong
                    focus on Europe and surrounding regions. We work with partners who
                    require reliable sourcing and consistent product availability.
                </p>
            </div>
        </div>
    </section>

    <section class="soft-section section-glow">
        <div class="container">
            <span class="section-eyebrow">Our role</span>
            <h2 class="section-title">Connecting supply with demand.</h2>
            <p class="section-text">
                We act as a link between suppliers and buyers, ensuring that processed
                fruit products move efficiently through international trade channels.
                Our role is to simplify sourcing while maintaining professional standards.
            </p>
        </div>
    </section>

    <section>
        <div class="container">
            <div class="cta-box">
                <h2>Interested in working with us?</h2>
                <p>
                    Get in touch with Tredla Foods Co. to learn more about our business,
                    our markets, and how we can support your sourcing needs.
                </p>
                <a href="/contact" class="btn btn-secondary">Contact Us</a>
            </div>
        </div>
    </section>
@endsection
