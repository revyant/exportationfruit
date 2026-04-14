@extends('layouts.app')

@section('title', 'Products')

@section('content')
    <section class="hero" style="padding-bottom: 40px;">
        <div class="container split-section" style="align-items: center;">
            <div>
                <span class="section-eyebrow">
                    {{ site_content('products_hero_eyebrow', 'Our product range') }}
                </span>

                <h1 style="max-width: 760px;">
                    {{ site_content('products_hero_title', 'Processed fruit products for industrial buyers and international trade.') }}
                </h1>

                <p class="section-text" style="margin-top: 18px; max-width: 680px;">
                    {{ site_content('products_hero_text', 'Tredla Foods Co. supplies processed fruit products for importers and manufacturers.') }}
                </p>

                <div class="hero-buttons" style="margin-top: 28px;">
                    <a href="{{ site_content('products_hero_button_1_link', '/contact') }}" class="btn btn-primary">
                        {{ site_content('products_hero_button_1_text', 'Request Product Information') }}
                    </a>
                    <a href="{{ site_content('products_hero_button_2_link', '#categories') }}" class="btn btn-secondary">
                        {{ site_content('products_hero_button_2_text', 'Browse Categories') }}
                    </a>
                </div>
            </div>

            <div class="image-panel" style="
                min-height: 420px;
                background-image:
                    linear-gradient(180deg, rgba(24,57,43,0.10), rgba(24,57,43,0.25)),
                    url('{{ site_content('products_hero_image') ? asset('storage/' . site_content('products_hero_image')) : 'https://images.unsplash.com/photo-1572441710534-6803c3d9c0c0?auto=format&fit=crop&w=1400&q=80' }}');
                background-size: cover;
                background-position: center;
            "></div>
        </div>
    </section>

    <section id="categories" class="soft-section section-glow">
        <div class="container">
            <span class="section-eyebrow">
                {{ site_content('products_categories_eyebrow', 'Categories') }}
            </span>

            <h2 class="section-title">
                {{ site_content('products_categories_title', 'Core product categories we supply.') }}
            </h2>

            <p class="section-text">
                {{ site_content('products_categories_text', 'Our portfolio supports commercial and industrial fruit supply.') }}
            </p>
        </div>
    </section>

    {{-- CATEGORY 1 --}}
    <section>
        <div class="container split-section">
            <div class="image-panel" style="
                min-height: 380px;
                background-image:
                    linear-gradient(180deg, rgba(24,57,43,0.08), rgba(24,57,43,0.18)),
                    url('{{ site_content('products_cat_1_image') ? asset('storage/' . site_content('products_cat_1_image')) : 'https://images.unsplash.com/photo-1604908176997-4316d7f13df9?auto=format&fit=crop&w=1200&q=80' }}');
                background-size: cover;
                background-position: center;
            "></div>

            <div>
                <span class="section-eyebrow">
                    {{ site_content('products_cat_1_number', '01') }}
                </span>

                <h2 class="section-title">
                    {{ site_content('products_cat_1_title', 'Frozen Fruits') }}
                </h2>

                <p class="section-text">
                    {{ site_content('products_cat_1_text', 'We supply high-quality frozen fruit products designed for long shelf life.') }}
                </p>

                <div class="feature-list" style="margin-top: 28px;">
                    <div class="feature-item">
                        <h3>{{ site_content('products_cat_1_feature_1_title', 'Longer storage potential') }}</h3>
                        <p>{{ site_content('products_cat_1_feature_1_text', 'Suitable for stable inventory handling.') }}</p>
                    </div>

                    <div class="feature-item">
                        <h3>{{ site_content('products_cat_1_feature_2_title', 'Reliable product consistency') }}</h3>
                        <p>{{ site_content('products_cat_1_feature_2_text', 'Prepared for industrial use.') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CATEGORY 2 --}}
    <section class="soft-section">
        <div class="container split-section">
            <div>
                <span class="section-eyebrow">
                    {{ site_content('products_cat_2_number', '02') }}
                </span>

                <h2 class="section-title">
                    {{ site_content('products_cat_2_title', 'Juice Concentrates') }}
                </h2>

                <p class="section-text">
                    {{ site_content('products_cat_2_text', 'Our juice concentrates are suitable for beverage production.') }}
                </p>

                <div class="feature-list" style="margin-top: 28px;">
                    <div class="feature-item">
                        <h3>{{ site_content('products_cat_2_feature_1_title', 'Beverage-ready') }}</h3>
                        <p>{{ site_content('products_cat_2_feature_1_text', 'Designed for production.') }}</p>
                    </div>

                    <div class="feature-item">
                        <h3>{{ site_content('products_cat_2_feature_2_title', 'Industrial use') }}</h3>
                        <p>{{ site_content('products_cat_2_feature_2_text', 'Adapted for manufacturers.') }}</p>
                    </div>
                </div>
            </div>

            <div class="image-panel" style="
                min-height: 380px;
                background-image:
                    linear-gradient(180deg, rgba(24,57,43,0.08), rgba(24,57,43,0.18)),
                    url('{{ site_content('products_cat_2_image') ? asset('storage/' . site_content('products_cat_2_image')) : 'https://images.unsplash.com/photo-1553279768-865429fa0078?auto=format&fit=crop&w=1200&q=80' }}');
                background-size: cover;
                background-position: center;
            "></div>
        </div>
    </section>

    {{-- CATEGORY 3 --}}
    <section>
        <div class="container split-section">
            <div class="image-panel" style="
                min-height: 380px;
                background-image:
                    linear-gradient(180deg, rgba(24,57,43,0.08), rgba(24,57,43,0.18)),
                    url('{{ site_content('products_cat_3_image') ? asset('storage/' . site_content('products_cat_3_image')) : 'https://images.unsplash.com/photo-1585238342028-9663c3dca5c3?auto=format&fit=crop&w=1200&q=80' }}');
                background-size: cover;
                background-position: center;
            "></div>

            <div>
                <span class="section-eyebrow">
                    {{ site_content('products_cat_3_number', '03') }}
                </span>

                <h2 class="section-title">
                    {{ site_content('products_cat_3_title', 'Purées & Pulps') }}
                </h2>

                <p class="section-text">
                    {{ site_content('products_cat_3_text', 'Fruit purées support food manufacturing.') }}
                </p>

                <div class="feature-list" style="margin-top: 28px;">
                    <div class="feature-item">
                        <h3>{{ site_content('products_cat_3_feature_1_title', 'Broad use') }}</h3>
                        <p>{{ site_content('products_cat_3_feature_1_text', 'Used in multiple industries.') }}</p>
                    </div>

                    <div class="feature-item">
                        <h3>{{ site_content('products_cat_3_feature_2_title', 'Reliable supply') }}</h3>
                        <p>{{ site_content('products_cat_3_feature_2_text', 'For importers.') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="container">
            <div class="cta-box">
                <h2>{{ site_content('products_cta_title', 'Looking for the right product?') }}</h2>
                <p>{{ site_content('products_cta_text', 'Contact us to discuss your needs.') }}</p>
                <a href="{{ site_content('products_cta_button_link', '/contact') }}" class="btn btn-secondary">
                    {{ site_content('products_cta_button_text', 'Contact Our Team') }}
                </a>
            </div>
        </div>
    </section>
@endsection
