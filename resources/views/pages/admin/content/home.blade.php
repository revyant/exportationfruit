@extends('layouts.app')

@section('content')
    <div class="container" style="padding: 40px 0; max-width: 1000px;">
        <h1>Edit Home Page Content</h1>

        @if(session('success'))
            <p style="color: green; margin: 15px 0;">{{ session('success') }}</p>
        @endif

        <div style="margin-bottom: 30px; display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="{{ route('admin.content.home') }}" style="padding: 10px 16px; background: #ddd; border-radius: 8px;">Home</a>
            <a href="{{ route('admin.content.about') }}" style="padding: 10px 16px; background: #eee; border-radius: 8px;">About</a>
            <a href="{{ route('admin.content.products') }}" style="padding: 10px 16px; background: #eee; border-radius: 8px;">Products</a>
            <a href="{{ route('admin.content.contact') }}" style="padding: 10px 16px; background: #eee; border-radius: 8px;">Contact</a>
        </div>

        <form method="POST" action="{{ route('admin.content.home.update') }}" enctype="multipart/form-data">
            @csrf

            <h2 style="margin-top: 30px;">Homepage Hero</h2>

            <div style="margin-bottom: 20px;">
                <label>Hero Eyebrow</label>
                <input type="text" name="home_hero_eyebrow" value="{{ $contents['home_hero_eyebrow'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Homepage Hero Title</label>
                <input type="text" name="home_hero_title" value="{{ $contents['home_hero_title'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Homepage Hero Text</label>
                <textarea name="home_hero_text" rows="4" style="width: 100%; padding: 10px;">{{ $contents['home_hero_text'] ?? '' }}</textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label>Homepage Hero Image</label>
                <input type="file" name="home_hero_image" accept="image/*" style="width: 100%; padding: 10px;">

                <p style="margin-top: 8px; color: #666; font-size: 14px;">
                    Recommended size: <strong>1600 × 1200 px</strong> — best ratio: <strong>4:3</strong>
                </p>

                @if(!empty($contents['home_hero_image']))
                    <div style="margin-top: 10px;">
                        <p>Current image:</p>
                        <img src="{{ asset('storage/' . $contents['home_hero_image']) }}" style="max-width: 200px;">
                    </div>
                @endif
            </div>

            <div style="margin-bottom: 20px;">
                <label>Hero Button 1 Text</label>
                <input type="text" name="home_hero_button_1_text" value="{{ $contents['home_hero_button_1_text'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Hero Button 1 Link</label>
                <input type="text" name="home_hero_button_1_link" value="{{ $contents['home_hero_button_1_link'] ?? '' }}" style="width: 100%; padding: 10px;" placeholder="/contact">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Hero Button 2 Text</label>
                <input type="text" name="home_hero_button_2_text" value="{{ $contents['home_hero_button_2_text'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Hero Button 2 Link</label>
                <input type="text" name="home_hero_button_2_link" value="{{ $contents['home_hero_button_2_link'] ?? '' }}" style="width: 100%; padding: 10px;" placeholder="/products">
            </div>

            <h2 style="margin-top: 30px;">Hero Meta Cards</h2>

            <div style="margin-bottom: 20px;">
                <label>Meta Card 1 Title</label>
                <input type="text" name="home_meta_1_title" value="{{ $contents['home_meta_1_title'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Meta Card 1 Text</label>
                <textarea name="home_meta_1_text" rows="3" style="width: 100%; padding: 10px;">{{ $contents['home_meta_1_text'] ?? '' }}</textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label>Meta Card 2 Title</label>
                <input type="text" name="home_meta_2_title" value="{{ $contents['home_meta_2_title'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Meta Card 2 Text</label>
                <textarea name="home_meta_2_text" rows="3" style="width: 100%; padding: 10px;">{{ $contents['home_meta_2_text'] ?? '' }}</textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label>Meta Card 3 Title</label>
                <input type="text" name="home_meta_3_title" value="{{ $contents['home_meta_3_title'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Meta Card 3 Text</label>
                <textarea name="home_meta_3_text" rows="3" style="width: 100%; padding: 10px;">{{ $contents['home_meta_3_text'] ?? '' }}</textarea>
            </div>

            <h2 style="margin-top: 30px;">Hero Badge</h2>

            <div style="margin-bottom: 20px;">
                <label>Hero Badge Small Text</label>
                <input type="text" name="home_hero_badge_small" value="{{ $contents['home_hero_badge_small'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Hero Badge Paragraph</label>
                <textarea name="home_hero_badge_text" rows="4" style="width: 100%; padding: 10px;">{{ $contents['home_hero_badge_text'] ?? '' }}</textarea>
            </div>

            <h2 style="margin-top: 30px;">About Section</h2>

            <div style="margin-bottom: 20px;">
                <label>About Eyebrow</label>
                <input type="text" name="about_eyebrow" value="{{ $contents['about_eyebrow'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>About Title</label>
                <input type="text" name="about_title" value="{{ $contents['about_title'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>About Text</label>
                <textarea name="about_text" rows="4" style="width: 100%; padding: 10px;">{{ $contents['about_text'] ?? '' }}</textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label>About Image</label>
                <input type="file" name="about_image" accept="image/*" style="width: 100%; padding: 10px;">

                <p style="margin-top: 8px; color: #666; font-size: 14px;">
                    Recommended size: <strong>1200 × 900 px</strong> — best ratio: <strong>4:3</strong>
                </p>

                @if(!empty($contents['about_image']))
                    <img src="{{ asset('storage/' . $contents['about_image']) }}" style="max-width: 140px; margin-top: 10px;">
                @endif
            </div>

            <h2 style="margin-top: 30px;">Products Intro Section</h2>

            <div style="margin-bottom: 20px;">
                <label>Products Eyebrow</label>
                <input type="text" name="products_eyebrow" value="{{ $contents['products_eyebrow'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Products Title</label>
                <input type="text" name="products_title" value="{{ $contents['products_title'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Products Text</label>
                <textarea name="products_text" rows="4" style="width: 100%; padding: 10px;">{{ $contents['products_text'] ?? '' }}</textarea>
            </div>

            <h2 style="margin-top: 30px;">Product Cards</h2>

            <div style="margin-bottom: 20px;">
                <label>Product Card 1 Title</label>
                <input type="text" name="product_card_1_title" value="{{ $contents['product_card_1_title'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Product Card 1 Text</label>
                <textarea name="product_card_1_text" rows="3" style="width: 100%; padding: 10px;">{{ $contents['product_card_1_text'] ?? '' }}</textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label>Product Card 1 Image</label>
                <input type="file" name="product_card_1_image" accept="image/*" style="width: 100%; padding: 10px;">
                <p style="margin-top: 8px; color: #666; font-size: 14px;">
                    Recommended size: <strong>1200 × 750 px</strong> — best ratio: <strong>8:5</strong>
                </p>
                @if(!empty($contents['product_card_1_image']))
                    <img src="{{ asset('storage/' . $contents['product_card_1_image']) }}" style="max-width: 140px; margin-top: 10px;">
                @endif
            </div>

            <div style="margin-bottom: 20px;">
                <label>Product Card 2 Title</label>
                <input type="text" name="product_card_2_title" value="{{ $contents['product_card_2_title'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Product Card 2 Text</label>
                <textarea name="product_card_2_text" rows="3" style="width: 100%; padding: 10px;">{{ $contents['product_card_2_text'] ?? '' }}</textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label>Product Card 2 Image</label>
                <input type="file" name="product_card_2_image" accept="image/*" style="width: 100%; padding: 10px;">
                <p style="margin-top: 8px; color: #666; font-size: 14px;">
                    Recommended size: <strong>1200 × 750 px</strong> — best ratio: <strong>8:5</strong>
                </p>
                @if(!empty($contents['product_card_2_image']))
                    <img src="{{ asset('storage/' . $contents['product_card_2_image']) }}" style="max-width: 140px; margin-top: 10px;">
                @endif
            </div>

            <div style="margin-bottom: 20px;">
                <label>Product Card 3 Title</label>
                <input type="text" name="product_card_3_title" value="{{ $contents['product_card_3_title'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Product Card 3 Text</label>
                <textarea name="product_card_3_text" rows="3" style="width: 100%; padding: 10px;">{{ $contents['product_card_3_text'] ?? '' }}</textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label>Product Card 3 Image</label>
                <input type="file" name="product_card_3_image" accept="image/*" style="width: 100%; padding: 10px;">
                <p style="margin-top: 8px; color: #666; font-size: 14px;">
                    Recommended size: <strong>1200 × 750 px</strong> — best ratio: <strong>8:5</strong>
                </p>
                @if(!empty($contents['product_card_3_image']))
                    <img src="{{ asset('storage/' . $contents['product_card_3_image']) }}" style="max-width: 140px; margin-top: 10px;">
                @endif
            </div>

            <h2 style="margin-top: 30px;">Who We Serve Section</h2>

            <div style="margin-bottom: 20px;">
                <label>Who We Serve Eyebrow</label>
                <input type="text" name="who_we_serve_eyebrow" value="{{ $contents['who_we_serve_eyebrow'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Who We Serve Title</label>
                <input type="text" name="who_we_serve_title" value="{{ $contents['who_we_serve_title'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Who We Serve Text</label>
                <textarea name="who_we_serve_text" rows="4" style="width: 100%; padding: 10px;">{{ $contents['who_we_serve_text'] ?? '' }}</textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label>Feature 1 Title</label>
                <input type="text" name="feature_1_title" value="{{ $contents['feature_1_title'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Feature 1 Text</label>
                <textarea name="feature_1_text" rows="3" style="width: 100%; padding: 10px;">{{ $contents['feature_1_text'] ?? '' }}</textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label>Feature 2 Title</label>
                <input type="text" name="feature_2_title" value="{{ $contents['feature_2_title'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Feature 2 Text</label>
                <textarea name="feature_2_text" rows="3" style="width: 100%; padding: 10px;">{{ $contents['feature_2_text'] ?? '' }}</textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label>Feature 3 Title</label>
                <input type="text" name="feature_3_title" value="{{ $contents['feature_3_title'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Feature 3 Text</label>
                <textarea name="feature_3_text" rows="3" style="width: 100%; padding: 10px;">{{ $contents['feature_3_text'] ?? '' }}</textarea>
            </div>

            <h2 style="margin-top: 30px;">Market Focus Section</h2>

            <div style="margin-bottom: 20px;">
                <label>Market Focus Eyebrow</label>
                <input type="text" name="market_focus_eyebrow" value="{{ $contents['market_focus_eyebrow'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Market Focus Title</label>
                <input type="text" name="market_focus_title" value="{{ $contents['market_focus_title'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Market Focus Text</label>
                <textarea name="market_focus_text" rows="4" style="width: 100%; padding: 10px;">{{ $contents['market_focus_text'] ?? '' }}</textarea>
            </div>

            <h2 style="margin-top: 30px;">Gallery</h2>

            <div style="margin-bottom: 20px;">
                <label>Gallery Image 1</label>
                <input type="file" name="gallery_image_1" accept="image/*" style="width: 100%; padding: 10px;">
                <p style="margin-top: 8px; color: #666; font-size: 14px;">
                    Recommended size: <strong>1200 × 1200 px</strong> — best ratio: <strong>1:1</strong>
                </p>
                @if(!empty($contents['gallery_image_1']))
                    <img src="{{ asset('storage/' . $contents['gallery_image_1']) }}" style="max-width: 140px; margin-top: 10px;">
                @endif
            </div>

            <div style="margin-bottom: 20px;">
                <label>Gallery Image 2</label>
                <input type="file" name="gallery_image_2" accept="image/*" style="width: 100%; padding: 10px;">
                <p style="margin-top: 8px; color: #666; font-size: 14px;">
                    Recommended size: <strong>1200 × 900 px</strong> — best ratio: <strong>4:3</strong>
                </p>
                @if(!empty($contents['gallery_image_2']))
                    <img src="{{ asset('storage/' . $contents['gallery_image_2']) }}" style="max-width: 140px; margin-top: 10px;">
                @endif
            </div>

            <div style="margin-bottom: 20px;">
                <label>Gallery Image 3</label>
                <input type="file" name="gallery_image_3" accept="image/*" style="width: 100%; padding: 10px;">
                <p style="margin-top: 8px; color: #666; font-size: 14px;">
                    Recommended size: <strong>1200 × 900 px</strong> — best ratio: <strong>4:3</strong>
                </p>
                @if(!empty($contents['gallery_image_3']))
                    <img src="{{ asset('storage/' . $contents['gallery_image_3']) }}" style="max-width: 140px; margin-top: 10px;">
                @endif
            </div>

            <h2 style="margin-top: 30px;">CTA</h2>

            <div style="margin-bottom: 20px;">
                <label>CTA Title</label>
                <input type="text" name="cta_title" value="{{ $contents['cta_title'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>CTA Text</label>
                <textarea name="cta_text" rows="4" style="width: 100%; padding: 10px;">{{ $contents['cta_text'] ?? '' }}</textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label>CTA Button Text</label>
                <input type="text" name="cta_button_text" value="{{ $contents['cta_button_text'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>CTA Button Link</label>
                <input type="text" name="cta_button_link" value="{{ $contents['cta_button_link'] ?? '' }}" style="width: 100%; padding: 10px;" placeholder="/contact">
            </div>

            <button type="submit" style="padding: 12px 20px;">Save Changes</button>
        </form>
    </div>
@endsection
