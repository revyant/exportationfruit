@extends('layouts.app')

@section('content')
    <div class="container" style="padding: 40px 0; max-width: 1000px;">
        <h1>Edit About Page Content</h1>

        @if(session('success'))
            <p style="color: green; margin: 15px 0;">{{ session('success') }}</p>
        @endif

        <div style="margin-bottom: 30px; display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="{{ route('admin.content.home') }}" style="padding: 10px 16px; background: #eee; border-radius: 8px;">Home</a>
            <a href="{{ route('admin.content.about') }}" style="padding: 10px 16px; background: #ddd; border-radius: 8px;">About</a>
            <a href="{{ route('admin.content.products') }}" style="padding: 10px 16px; background: #eee; border-radius: 8px;">Products</a>
            <a href="{{ route('admin.content.contact') }}" style="padding: 10px 16px; background: #eee; border-radius: 8px;">Contact</a>
        </div>

        <form method="POST" action="{{ route('admin.content.about.update') }}" enctype="multipart/form-data">
            @csrf

            <h2 style="margin-top: 30px;">About Hero</h2>

            <div style="margin-bottom: 20px;">
                <label>About Eyebrow</label>
                <input type="text" name="about_hero_eyebrow" value="{{ $contents['about_hero_eyebrow'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>About Title</label>
                <input type="text" name="about_title" value="{{ $contents['about_title'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>About Text</label>
                <textarea name="about_text" rows="4" style="width: 100%; padding: 10px;">{{ $contents['about_text'] ?? '' }}</textarea>
            </div>

            <h2 style="margin-top: 30px;">Our Approach</h2>

            <div style="margin-bottom: 20px;">
                <label>Approach Eyebrow</label>
                <input type="text" name="about_approach_eyebrow" value="{{ $contents['about_approach_eyebrow'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Approach Title</label>
                <input type="text" name="about_approach_title" value="{{ $contents['about_approach_title'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Approach Text</label>
                <textarea name="about_approach_text" rows="4" style="width: 100%; padding: 10px;">{{ $contents['about_approach_text'] ?? '' }}</textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label>Approach Image</label>
                <input type="file" name="about_approach_image" accept="image/*" style="width: 100%; padding: 10px;">
                <p style="margin-top: 8px; color: #666; font-size: 14px;">
                    Recommended size: <strong>1200 × 900 px</strong> — best ratio: <strong>4:3</strong>
                </p>
                @if(!empty($contents['about_approach_image']))
                    <img src="{{ asset('storage/' . $contents['about_approach_image']) }}" style="max-width: 140px; margin-top: 10px;">
                @endif
            </div>

            <h2 style="margin-top: 30px;">Values Section</h2>

            <div style="margin-bottom: 20px;">
                <label>Values Eyebrow</label>
                <input type="text" name="about_values_eyebrow" value="{{ $contents['about_values_eyebrow'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Values Title</label>
                <input type="text" name="about_values_title" value="{{ $contents['about_values_title'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Value Card 1 Title</label>
                <input type="text" name="about_value_1_title" value="{{ $contents['about_value_1_title'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Value Card 1 Text</label>
                <textarea name="about_value_1_text" rows="3" style="width: 100%; padding: 10px;">{{ $contents['about_value_1_text'] ?? '' }}</textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label>Value Card 2 Title</label>
                <input type="text" name="about_value_2_title" value="{{ $contents['about_value_2_title'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Value Card 2 Text</label>
                <textarea name="about_value_2_text" rows="3" style="width: 100%; padding: 10px;">{{ $contents['about_value_2_text'] ?? '' }}</textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label>Value Card 3 Title</label>
                <input type="text" name="about_value_3_title" value="{{ $contents['about_value_3_title'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Value Card 3 Text</label>
                <textarea name="about_value_3_text" rows="3" style="width: 100%; padding: 10px;">{{ $contents['about_value_3_text'] ?? '' }}</textarea>
            </div>

            <h2 style="margin-top: 30px;">Market Focus</h2>

            <div style="margin-bottom: 20px;">
                <label>Market Eyebrow</label>
                <input type="text" name="about_market_eyebrow" value="{{ $contents['about_market_eyebrow'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Market Title</label>
                <input type="text" name="about_market_title" value="{{ $contents['about_market_title'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Market Text</label>
                <textarea name="about_market_text" rows="4" style="width: 100%; padding: 10px;">{{ $contents['about_market_text'] ?? '' }}</textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label>Market Image</label>
                <input type="file" name="about_market_image" accept="image/*" style="width: 100%; padding: 10px;">
                <p style="margin-top: 8px; color: #666; font-size: 14px;">
                    Recommended size: <strong>1200 × 900 px</strong> — best ratio: <strong>4:3</strong>
                </p>
                @if(!empty($contents['about_market_image']))
                    <img src="{{ asset('storage/' . $contents['about_market_image']) }}" style="max-width: 140px; margin-top: 10px;">
                @endif
            </div>

            <h2 style="margin-top: 30px;">Our Role</h2>

            <div style="margin-bottom: 20px;">
                <label>Role Eyebrow</label>
                <input type="text" name="about_role_eyebrow" value="{{ $contents['about_role_eyebrow'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Role Title</label>
                <input type="text" name="about_role_title" value="{{ $contents['about_role_title'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Role Text</label>
                <textarea name="about_role_text" rows="4" style="width: 100%; padding: 10px;">{{ $contents['about_role_text'] ?? '' }}</textarea>
            </div>

            <h2 style="margin-top: 30px;">CTA</h2>

            <div style="margin-bottom: 20px;">
                <label>CTA Title</label>
                <input type="text" name="about_cta_title" value="{{ $contents['about_cta_title'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>CTA Text</label>
                <textarea name="about_cta_text" rows="4" style="width: 100%; padding: 10px;">{{ $contents['about_cta_text'] ?? '' }}</textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label>CTA Button Text</label>
                <input type="text" name="about_cta_button_text" value="{{ $contents['about_cta_button_text'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>CTA Button Link</label>
                <input type="text" name="about_cta_button_link" value="{{ $contents['about_cta_button_link'] ?? '' }}" style="width: 100%; padding: 10px;" placeholder="/contact">
            </div>

            <button type="submit" style="padding: 12px 20px;">Save Changes</button>
        </form>
    </div>
@endsection
