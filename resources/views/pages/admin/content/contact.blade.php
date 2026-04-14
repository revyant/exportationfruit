@extends('layouts.app')

@section('content')
    <div class="container" style="padding: 40px 0; max-width: 1000px;">
        <h1>Edit Contact Page Content</h1>

        @if(session('success'))
            <p style="color: green; margin: 15px 0;">{{ session('success') }}</p>
        @endif

        <div style="margin-bottom: 30px; display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="{{ route('admin.content.home') }}" style="padding: 10px 16px; background: #eee; border-radius: 8px;">Home</a>
            <a href="{{ route('admin.content.about') }}" style="padding: 10px 16px; background: #eee; border-radius: 8px;">About</a>
            <a href="{{ route('admin.content.products') }}" style="padding: 10px 16px; background: #eee; border-radius: 8px;">Products</a>
            <a href="{{ route('admin.content.contact') }}" style="padding: 10px 16px; background: #ddd; border-radius: 8px;">Contact</a>
        </div>

        <form method="POST" action="{{ route('admin.content.contact.update') }}" enctype="multipart/form-data">
            @csrf

            <h2 style="margin-top: 30px;">Contact Page</h2>

            <div style="margin-bottom: 20px;">
                <label>Section Eyebrow</label>
                <input type="text" name="contact_eyebrow" value="{{ $contents['contact_eyebrow'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Contact Title</label>
                <input type="text" name="contact_title" value="{{ $contents['contact_title'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Contact Text</label>
                <textarea name="contact_text" rows="4" style="width: 100%; padding: 10px;">{{ $contents['contact_text'] ?? '' }}</textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label>Contact Email</label>
                <input type="text" name="contact_email" value="{{ $contents['contact_email'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Contact Phone</label>
                <input type="text" name="contact_phone" value="{{ $contents['contact_phone'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label>Form Button Text</label>
                <input type="text" name="contact_button_text" value="{{ $contents['contact_button_text'] ?? '' }}" style="width: 100%; padding: 10px;">
            </div>

            <button type="submit" style="padding: 12px 20px;">Save Changes</button>
        </form>
    </div>
@endsection
