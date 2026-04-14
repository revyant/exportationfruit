@extends('layouts.app')

@section('title', 'About')

@section('content')
    <section class="hero" style="padding-bottom: 40px;">
        <div class="container" style="max-width: 900px;">
            <span class="section-eyebrow">
                {{ site_content('about_hero_eyebrow', 'About us') }}
            </span>

            <h1>{{ site_content('about_title', 'Focused on reliable trade and long-term partnerships.') }}</h1>

            <p class="section-text" style="margin-top: 18px;">
                {{ site_content('about_text', 'Tredla Foods Co. operates in the international trade of processed fruit products.') }}
            </p>
        </div>
    </section>

    <section>
        <div class="container split-section">
            <div>
                <span class="section-eyebrow">
                    {{ site_content('about_approach_eyebrow', 'Our approach') }}
                </span>

                <h2 class="section-title">
                    {{ site_content('about_approach_title', 'Built around consistency and professionalism.') }}
                </h2>

                <p class="section-text">
                    {{ site_content('about_approach_text', 'We focus on reliability, coordination, and long-term business relationships.') }}
                </p>
            </div>

            <div class="image-panel" style="
                min-height: 400px;
                background-image:
                    linear-gradient(180deg, rgba(24,57,43,0.08), rgba(24,57,43,0.2)),
                    url('{{ site_content('about_approach_image') ? asset('storage/' . site_content('about_approach_image')) : 'https://images.unsplash.com/photo-1559526324-593bc073d938?auto=format&fit=crop&w=1200&q=80' }}');
                background-size: cover;
                background-position: center;
            "></div>
        </div>
    </section>

    <section class="soft-section section-glow">
        <div class="container">
            <span class="section-eyebrow">
                {{ site_content('about_values_eyebrow', 'What defines us') }}
            </span>

            <h2 class="section-title">
                {{ site_content('about_values_title', 'A business built on practical trade values.') }}
            </h2>

            <div class="cards" style="margin-top: 40px;">
                <div class="card">
                    <div class="card-body">
                        <h3>{{ site_content('about_value_1_title', 'Reliability') }}</h3>
                        <p>{{ site_content('about_value_1_text', 'We focus on consistent supply and dependable coordination.') }}</p>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h3>{{ site_content('about_value_2_title', 'Long-term partnerships') }}</h3>
                        <p>{{ site_content('about_value_2_text', 'We aim to build sustainable business relationships.') }}</p>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h3>{{ site_content('about_value_3_title', 'Clear communication') }}</h3>
                        <p>{{ site_content('about_value_3_text', 'We prioritize transparency and efficiency in all stages.') }}</p>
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
                    url('{{ site_content('about_market_image') ? asset('storage/' . site_content('about_market_image')) : 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=1200&q=80' }}');
                background-size: cover;
                background-position: center;
            "></div>

            <div>
                <span class="section-eyebrow">
                    {{ site_content('about_market_eyebrow', 'Market focus') }}
                </span>

                <h2 class="section-title">
                    {{ site_content('about_market_title', 'Serving international markets with a European focus.') }}
                </h2>

                <p class="section-text">
                    {{ site_content('about_market_text', 'We operate across international markets with a strong focus on Europe.') }}
                </p>
            </div>
        </div>
    </section>

    <section class="soft-section section-glow">
        <div class="container">
            <span class="section-eyebrow">
                {{ site_content('about_role_eyebrow', 'Our role') }}
            </span>

            <h2 class="section-title">
                {{ site_content('about_role_title', 'Connecting supply with demand.') }}
            </h2>

            <p class="section-text">
                {{ site_content('about_role_text', 'We link suppliers and buyers to ensure efficient trade and sourcing.') }}
            </p>
        </div>
    </section>

    <section>
        <div class="container">
            <div class="cta-box">
                <h2>{{ site_content('about_cta_title', 'Interested in working with us?') }}</h2>
                <p>
                    {{ site_content('about_cta_text', 'Get in touch with Tredla Foods Co. to learn more about our business, our markets, and how we can support your sourcing needs.') }}
                </p>
                <a href="{{ site_content('about_cta_button_link', '/contact') }}" class="btn btn-secondary">
                    {{ site_content('about_cta_button_text', 'Contact Us') }}
                </a>
            </div>
        </div>
    </section>
@endsection
