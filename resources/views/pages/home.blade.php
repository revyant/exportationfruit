@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <section class="hero">
        <div class="hero-slideshow">
            <div class="hero-slide hero-slide-1"></div>
            <div class="hero-slide hero-slide-2"></div>
            <div class="hero-slide hero-slide-3"></div>
        </div>

        <div class="hero-overlay-shape hero-overlay-one"></div>
        <div class="hero-overlay-shape hero-overlay-two"></div>

        <div class="container hero-grid">
            <div class="hero-copy">
                <span class="section-eyebrow">
                    {{ site_content('home_hero_eyebrow', 'Processed fruit trade') }}
                </span>

                <h1>{{ site_content('home_hero_title', 'Reliable supply of processed fruit products worldwide.') }}</h1>

                <p>
                    {{ site_content('home_hero_text', 'Tredla Foods Co. specializes in sourcing and distributing processed fruit products for international buyers.') }}
                </p>

                <div class="hero-buttons">
                    <a href="{{ site_content('home_hero_button_1_link', '/contact') }}" class="btn btn-primary">
                        {{ site_content('home_hero_button_1_text', 'Request Information') }}
                    </a>

                    <a href="{{ site_content('home_hero_button_2_link', '/products') }}" class="btn btn-secondary">
                        {{ site_content('home_hero_button_2_text', 'View Products') }}
                    </a>
                </div>

                <div class="hero-meta">
                    <div class="meta-card">
                        <strong>{{ site_content('home_meta_1_title', 'Global Supply') }}</strong>
                        <span>{{ site_content('home_meta_1_text', 'Serving international markets across Europe') }}</span>
                    </div>

                    <div class="meta-card">
                        <strong>{{ site_content('home_meta_2_title', 'Processed Products') }}</strong>
                        <span>{{ site_content('home_meta_2_text', 'Frozen, concentrates, purées, and more') }}</span>
                    </div>

                    <div class="meta-card">
                        <strong>{{ site_content('home_meta_3_title', 'B2B Focus') }}</strong>
                        <span>{{ site_content('home_meta_3_text', 'Working with importers and distributors') }}</span>
                    </div>
                </div>
            </div>

            <div class="hero-visual"
                 style="background-image: linear-gradient(180deg, rgba(24,57,43,0.12), rgba(24,57,43,0.3)), url('{{ site_content('home_hero_image') ? asset('storage/' . site_content('home_hero_image')) : 'https://images.unsplash.com/photo-1619566636858-adf3ef46400b?auto=format&fit=crop&w=1200&q=80' }}'); background-size: contain; background-repeat: no-repeat; background-position: center; background-color: #e9ece8;"
            >
                <div class="hero-image-fit"></div>
                <div class="floating-fruit fruit-one"></div>
                <div class="floating-fruit fruit-two"></div>
                <div class="floating-fruit fruit-three"></div>

                <div class="hero-badge">
                    <small>{{ site_content('home_hero_badge_small', 'International fruit trade') }}</small>
                    <p>
                        {{ site_content('home_hero_badge_text', 'We connect suppliers and buyers through efficient sourcing, professional coordination, and reliable distribution.') }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="container split-section">
            <div>
                <span class="section-eyebrow">
                    {{ site_content('about_eyebrow', 'What we do') }}
                </span>

                <h2 class="section-title">
                    {{ site_content('about_title', 'Specialized in processed fruit products.') }}
                </h2>

                <p class="section-text">
                    {{ site_content('about_text', 'We focus on sourcing and distribution of processed fruit products.') }}
                </p>
            </div>

            <div class="image-panel" style="
                background-image:
                    linear-gradient(180deg, rgba(24,57,43,0.08), rgba(24,57,43,0.2)),
                    url('{{ site_content('about_image') ? asset('storage/' . site_content('about_image')) : 'https://images.unsplash.com/photo-1574226516831-e1dff420e37f?auto=format&fit=crop&w=1200&q=80' }}');
                background-size: cover;
                background-position: center;
            "></div>
        </div>
    </section>

    <section class="soft-section section-glow">
        <div class="container">
            <span class="section-eyebrow">
                {{ site_content('products_eyebrow', 'Our products') }}
            </span>

            <h2 class="section-title">
                {{ site_content('products_title', 'Product categories for industrial and commercial use.') }}
            </h2>

            <p class="section-text">
                {{ site_content('products_text', 'We supply processed fruit products for manufacturers and distributors.') }}
            </p>

            <div class="cards">
                <div class="card">
                    <div class="card-image" style="background-image: url('{{ site_content('product_card_1_image') ? asset('storage/' . site_content('product_card_1_image')) : 'https://images.unsplash.com/photo-1604908176997-4316d7f13df9?auto=format&fit=crop&w=1000&q=80' }}');"></div>
                    <div class="card-body">
                        <h3>{{ site_content('product_card_1_title', 'Frozen Fruits') }}</h3>
                        <p>{{ site_content('product_card_1_text', 'High-quality frozen fruit prepared for long shelf life and export distribution.') }}</p>
                    </div>
                </div>

                <div class="card">
                    <div class="card-image" style="background-image: url('{{ site_content('product_card_2_image') ? asset('storage/' . site_content('product_card_2_image')) : 'https://images.unsplash.com/photo-1572441710534-6803c3d9c0c0?auto=format&fit=crop&w=1000&q=80' }}');"></div>
                    <div class="card-body">
                        <h3>{{ site_content('product_card_2_title', 'Juice Concentrates') }}</h3>
                        <p>{{ site_content('product_card_2_text', 'Fruit juice concentrates suitable for industrial processing and beverage production.') }}</p>
                    </div>
                </div>

                <div class="card">
                    <div class="card-image" style="background-image: url('{{ site_content('product_card_3_image') ? asset('storage/' . site_content('product_card_3_image')) : 'https://images.unsplash.com/photo-1585238342028-9663c3dca5c3?auto=format&fit=crop&w=1000&q=80' }}');"></div>
                    <div class="card-body">
                        <h3>{{ site_content('product_card_3_title', 'Purées & Pulps') }}</h3>
                        <p>{{ site_content('product_card_3_text', 'Processed fruit ingredients designed for food manufacturing and commercial use.') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="container split-section">
            <div>
                <span class="section-eyebrow">{{ site_content('who_we_serve_eyebrow', 'Who we serve') }}</span>
                <h2 class="section-title">{{ site_content('who_we_serve_title', 'Built for importers, distributors, and food companies.') }}</h2>
                <p class="section-text">
                    {{ site_content('who_we_serve_text', 'Our clients include businesses that require reliable sourcing and consistent supply of processed fruit products for their operations.') }}
                </p>
            </div>

            <div class="feature-list">
                <div class="feature-item">
                    <h3>{{ site_content('feature_1_title', 'Importers & wholesalers') }}</h3>
                    <p>{{ site_content('feature_1_text', 'Supporting large-scale distribution and trade operations.') }}</p>
                </div>

                <div class="feature-item">
                    <h3>{{ site_content('feature_2_title', 'Food manufacturers') }}</h3>
                    <p>{{ site_content('feature_2_text', 'Supplying ingredients for production and processing needs.') }}</p>
                </div>

                <div class="feature-item">
                    <h3>{{ site_content('feature_3_title', 'Beverage companies') }}</h3>
                    <p>{{ site_content('feature_3_text', 'Providing fruit-based inputs for juice and drink production.') }}</p>
                </div>
            </div>
        </div>
    </section>

    <section class="soft-section section-glow">
        <div class="container">
            <span class="section-eyebrow">{{ site_content('market_focus_eyebrow', 'Market focus') }}</span>
            <h2 class="section-title">{{ site_content('market_focus_title', 'Serving international markets across Europe.') }}</h2>
            <p class="section-text">
                {{ site_content('market_focus_text', 'We operate with a strong focus on European markets, including Eastern Europe, and work with partners across multiple regions to ensure efficient trade and supply.') }}
            </p>

            <div class="gallery-grid">
                <div class="gallery-item tall" style="background-image: url('{{ site_content('gallery_image_1') ? asset('storage/' . site_content('gallery_image_1')) : 'https://images.unsplash.com/photo-1506806732259-39c2d0268443?auto=format&fit=crop&w=1200&q=80' }}');"></div>

                <div class="gallery-item" style="background-image: url('{{ site_content('gallery_image_2') ? asset('storage/' . site_content('gallery_image_2')) : 'https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=1000&q=80' }}');"></div>

                <div class="gallery-item" style="background-image: url('{{ site_content('gallery_image_3') ? asset('storage/' . site_content('gallery_image_3')) : 'https://images.unsplash.com/photo-1529070538774-1843cb3265df?auto=format&fit=crop&w=1000&q=80' }}');"></div>
            </div>
        </div>
    </section>

    <section>
        <div class="container">
            <div class="cta-box">
                <h2>{{ site_content('cta_title', 'Looking for a reliable supplier of processed fruit products?') }}</h2>
                <p>
                    {{ site_content('cta_text', 'Contact Tredla Foods Co. to learn more about product availability, specifications, and how we can support your business needs.') }}
                </p>
                <a href="{{ site_content('cta_button_link', '/contact') }}" class="btn btn-secondary">
                    {{ site_content('cta_button_text', 'Get in Touch') }}
                </a>
            </div>
        </div>
    </section>
@endsection
