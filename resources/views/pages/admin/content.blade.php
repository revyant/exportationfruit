@extends('layouts.app')

@section('content')
    <div class="container" style="padding: 40px 0;">
        <h1>Edit Website Content</h1>

        @if(session('success'))
            <p style="color: green; margin: 15px 0;">{{ session('success') }}</p>
        @endif

        <form method="POST" action="{{ route('admin.content.update') }}">
            @csrf

            <div style="margin-bottom: 20px;">
                <label>Homepage Hero Title</label>
                <input type="text" name="home_hero_title" value="{{ $contents['home_hero_title'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Homepage Text</label>
                <textarea name="home_hero_text" rows="4" style="width: 100%; padding: 10px;">{{ $contents['home_hero_text'] ?? '' }}</textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label>Homepage Hero Image URL</label>
                <input type="text" name="home_hero_image" value="{{ $contents['home_hero_image'] ?? '' }}" style="width: 100%; padding: 10px;">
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
                <label>Products Title</label>
                <input type="text" name="products_title" value="{{ $contents['products_title'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Products Text</label>
                <textarea name="products_text" rows="4" style="width: 100%; padding: 10px;">{{ $contents['products_text'] ?? '' }}</textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label>Contact Email</label>
                <input type="text" name="contact_email" value="{{ $contents['contact_email'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Contact Phone</label>
                <input type="text" name="contact_phone" value="{{ $contents['contact_phone'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <button type="submit" style="padding: 12px 20px;">Save Changes</button>
        </form>
    </div>
@endsection
