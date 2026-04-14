@extends('layouts.app')

@section('content')
    <div class="container" style="padding: 40px 0; max-width: 1000px;">
        <h1>Edit Products Page Content</h1>

        @if(session('success'))
            <p style="color: green; margin: 15px 0;">{{ session('success') }}</p>
        @endif

        <div style="margin-bottom: 30px; display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="{{ route('admin.content.home') }}" style="padding: 10px 16px; background: #eee; border-radius: 8px;">Home</a>
            <a href="{{ route('admin.content.about') }}" style="padding: 10px 16px; background: #eee; border-radius: 8px;">About</a>
            <a href="{{ route('admin.content.products') }}" style="padding: 10px 16px; background: #ddd; border-radius: 8px;">Products</a>
            <a href="{{ route('admin.content.contact') }}" style="padding: 10px 16px; background: #eee; border-radius: 8px;">Contact</a>
        </div>

        <form method="POST" action="{{ route('admin.content.products.update') }}" enctype="multipart/form-data">
            @csrf

            <h2 style="margin-top: 30px;">Products Hero</h2>

            <div style="margin-bottom: 20px;">
                <label>Hero Eyebrow</label>
                <input type="text" name="products_hero_eyebrow" value="{{ $contents['products_hero_eyebrow'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Hero Title</label>
                <input type="text" name="products_hero_title" value="{{ $contents['products_hero_title'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Hero Text</label>
                <textarea name="products_hero_text" rows="4" style="width: 100%; padding: 10px;">{{ $contents['products_hero_text'] ?? '' }}</textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label>Hero Button 1 Text</label>
                <input type="text" name="products_hero_button_1_text" value="{{ $contents['products_hero_button_1_text'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Hero Button 1 Link</label>
                <input type="text" name="products_hero_button_1_link" value="{{ $contents['products_hero_button_1_link'] ?? '' }}" style="width: 100%; padding: 10px;" placeholder="/contact">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Hero Button 2 Text</label>
                <input type="text" name="products_hero_button_2_text" value="{{ $contents['products_hero_button_2_text'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Hero Button 2 Link</label>
                <input type="text" name="products_hero_button_2_link" value="{{ $contents['products_hero_button_2_link'] ?? '' }}" style="width: 100%; padding: 10px;" placeholder="#categories">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Hero Image</label>
                <input type="file" name="products_hero_image" accept="image/*" style="width: 100%; padding: 10px;">
                <p style="margin-top: 8px; color: #666; font-size: 14px;">
                    Recommended size: <strong>1200 × 900 px</strong> — best ratio: <strong>4:3</strong>
                </p>
                @if(!empty($contents['products_hero_image']))
                    <img src="{{ asset('storage/' . $contents['products_hero_image']) }}" style="max-width: 140px; margin-top: 10px;">
                @endif
            </div>

            <h2 style="margin-top: 30px;">Categories Intro</h2>

            <div style="margin-bottom: 20px;">
                <label>Categories Eyebrow</label>
                <input type="text" name="products_categories_eyebrow" value="{{ $contents['products_categories_eyebrow'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Categories Title</label>
                <input type="text" name="products_categories_title" value="{{ $contents['products_categories_title'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Categories Text</label>
                <textarea name="products_categories_text" rows="4" style="width: 100%; padding: 10px;">{{ $contents['products_categories_text'] ?? '' }}</textarea>
            </div>

            <h2 style="margin-top: 30px;">Category 1</h2>

            <div style="margin-bottom: 20px;">
                <label>Category 1 Number</label>
                <input type="text" name="products_cat_1_number" value="{{ $contents['products_cat_1_number'] ?? '' }}" style="width: 100%; padding: 10px;" placeholder="01">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Category 1 Title</label>
                <input type="text" name="products_cat_1_title" value="{{ $contents['products_cat_1_title'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Category 1 Text</label>
                <textarea name="products_cat_1_text" rows="4" style="width: 100%; padding: 10px;">{{ $contents['products_cat_1_text'] ?? '' }}</textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label>Category 1 Feature 1 Title</label>
                <input type="text" name="products_cat_1_feature_1_title" value="{{ $contents['products_cat_1_feature_1_title'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Category 1 Feature 1 Text</label>
                <textarea name="products_cat_1_feature_1_text" rows="3" style="width: 100%; padding: 10px;">{{ $contents['products_cat_1_feature_1_text'] ?? '' }}</textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label>Category 1 Feature 2 Title</label>
                <input type="text" name="products_cat_1_feature_2_title" value="{{ $contents['products_cat_1_feature_2_title'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Category 1 Feature 2 Text</label>
                <textarea name="products_cat_1_feature_2_text" rows="3" style="width: 100%; padding: 10px;">{{ $contents['products_cat_1_feature_2_text'] ?? '' }}</textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label>Category 1 Image</label>
                <input type="file" name="products_cat_1_image" accept="image/*" style="width: 100%; padding: 10px;">
                <p style="margin-top: 8px; color: #666; font-size: 14px;">
                    Recommended size: <strong>1200 × 900 px</strong> — best ratio: <strong>4:3</strong>
                </p>
                @if(!empty($contents['products_cat_1_image']))
                    <img src="{{ asset('storage/' . $contents['products_cat_1_image']) }}" style="max-width: 140px; margin-top: 10px;">
                @endif
            </div>

            <h2 style="margin-top: 30px;">Category 2</h2>

            <div style="margin-bottom: 20px;">
                <label>Category 2 Number</label>
                <input type="text" name="products_cat_2_number" value="{{ $contents['products_cat_2_number'] ?? '' }}" style="width: 100%; padding: 10px;" placeholder="02">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Category 2 Title</label>
                <input type="text" name="products_cat_2_title" value="{{ $contents['products_cat_2_title'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Category 2 Text</label>
                <textarea name="products_cat_2_text" rows="4" style="width: 100%; padding: 10px;">{{ $contents['products_cat_2_text'] ?? '' }}</textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label>Category 2 Feature 1 Title</label>
                <input type="text" name="products_cat_2_feature_1_title" value="{{ $contents['products_cat_2_feature_1_title'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Category 2 Feature 1 Text</label>
                <textarea name="products_cat_2_feature_1_text" rows="3" style="width: 100%; padding: 10px;">{{ $contents['products_cat_2_feature_1_text'] ?? '' }}</textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label>Category 2 Feature 2 Title</label>
                <input type="text" name="products_cat_2_feature_2_title" value="{{ $contents['products_cat_2_feature_2_title'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Category 2 Feature 2 Text</label>
                <textarea name="products_cat_2_feature_2_text" rows="3" style="width: 100%; padding: 10px;">{{ $contents['products_cat_2_feature_2_text'] ?? '' }}</textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label>Category 2 Image</label>
                <input type="file" name="products_cat_2_image" accept="image/*" style="width: 100%; padding: 10px;">
                <p style="margin-top: 8px; color: #666; font-size: 14px;">
                    Recommended size: <strong>1200 × 900 px</strong> — best ratio: <strong>4:3</strong>
                </p>
                @if(!empty($contents['products_cat_2_image']))
                    <img src="{{ asset('storage/' . $contents['products_cat_2_image']) }}" style="max-width: 140px; margin-top: 10px;">
                @endif
            </div>

            <h2 style="margin-top: 30px;">Category 3</h2>

            <div style="margin-bottom: 20px;">
                <label>Category 3 Number</label>
                <input type="text" name="products_cat_3_number" value="{{ $contents['products_cat_3_number'] ?? '' }}" style="width: 100%; padding: 10px;" placeholder="03">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Category 3 Title</label>
                <input type="text" name="products_cat_3_title" value="{{ $contents['products_cat_3_title'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Category 3 Text</label>
                <textarea name="products_cat_3_text" rows="4" style="width: 100%; padding: 10px;">{{ $contents['products_cat_3_text'] ?? '' }}</textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label>Category 3 Feature 1 Title</label>
                <input type="text" name="products_cat_3_feature_1_title" value="{{ $contents['products_cat_3_feature_1_title'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Category 3 Feature 1 Text</label>
                <textarea name="products_cat_3_feature_1_text" rows="3" style="width: 100%; padding: 10px;">{{ $contents['products_cat_3_feature_1_text'] ?? '' }}</textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label>Category 3 Feature 2 Title</label>
                <input type="text" name="products_cat_3_feature_2_title" value="{{ $contents['products_cat_3_feature_2_title'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Category 3 Feature 2 Text</label>
                <textarea name="products_cat_3_feature_2_text" rows="3" style="width: 100%; padding: 10px;">{{ $contents['products_cat_3_feature_2_text'] ?? '' }}</textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label>Category 3 Image</label>
                <input type="file" name="products_cat_3_image" accept="image/*" style="width: 100%; padding: 10px;">
                <p style="margin-top: 8px; color: #666; font-size: 14px;">
                    Recommended size: <strong>1200 × 900 px</strong> — best ratio: <strong>4:3</strong>
                </p>
                @if(!empty($contents['products_cat_3_image']))
                    <img src="{{ asset('storage/' . $contents['products_cat_3_image']) }}" style="max-width: 140px; margin-top: 10px;">
                @endif
            </div>

            <h2 style="margin-top: 30px;">CTA</h2>

            <div style="margin-bottom: 20px;">
                <label>CTA Title</label>
                <input type="text" name="products_cta_title" value="{{ $contents['products_cta_title'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>CTA Text</label>
                <textarea name="products_cta_text" rows="4" style="width: 100%; padding: 10px;">{{ $contents['products_cta_text'] ?? '' }}</textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label>CTA Button Text</label>
                <input type="text" name="products_cta_button_text" value="{{ $contents['products_cta_button_text'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>CTA Button Link</label>
                <input type="text" name="products_cta_button_link" value="{{ $contents['products_cta_button_link'] ?? '' }}" style="width: 100%; padding: 10px;" placeholder="/contact">
            </div>

            <button type="submit" style="padding: 12px 20px;">Save Changes</button>
        </form>
    </div>
@endsection
