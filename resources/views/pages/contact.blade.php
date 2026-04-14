@extends('layouts.app')

@section('title', 'Contact - Tredla Foods Co.')

@section('content')

    <section class="soft-section">
        <div class="container">
            <span class="section-eyebrow">
                {{ site_content('contact_eyebrow', 'Contact') }}
            </span>

            <h1 class="section-title">
                {{ site_content('contact_title', 'Get in touch') }}
            </h1>

            <p class="section-text">
                {{ site_content('contact_text', 'Reach out to discuss supply opportunities, partnerships, or product availability.') }}
            </p>

            <div style="margin-top: 20px;">
                <p><strong>Email:</strong> {{ site_content('contact_email', 'info@example.com') }}</p>
                <p><strong>Phone:</strong> {{ site_content('contact_phone', '+31 000 000 000') }}</p>
            </div>

            <div style="margin-top: 40px; max-width: 700px;">

                @if(session('success'))
                    <div style="margin-bottom: 20px; padding: 14px 16px; border-radius: 14px; background: #eef6ef; color: var(--forest-dark); border: 1px solid #cfe3d2;">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div style="margin-bottom: 20px; padding: 14px 16px; border-radius: 14px; background: #fff4f4; color: #8a1f1f; border: 1px solid #efcaca;">
                        Please correct the highlighted fields below.
                    </div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST" style="display: grid; gap: 16px;">
                    @csrf

                    <div>
                        <input
                            type="text"
                            name="name"
                            placeholder="Your name"
                            value="{{ old('name') }}"
                            style="width: 100%; padding: 14px 16px; border: 1px solid {{ $errors->has('name') ? '#d9534f' : 'var(--line)' }}; border-radius: 14px; font-size: 1rem; background: #fff;"
                        >
                        @error('name')
                        <p style="margin-top: 8px; font-size: 0.92rem; color: #b42318;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <input
                            type="email"
                            name="email"
                            placeholder="Your email"
                            value="{{ old('email') }}"
                            style="width: 100%; padding: 14px 16px; border: 1px solid {{ $errors->has('email') ? '#d9534f' : 'var(--line)' }}; border-radius: 14px; font-size: 1rem; background: #fff;"
                        >
                        @error('email')
                        <p style="margin-top: 8px; font-size: 0.92rem; color: #b42318;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <input
                            type="text"
                            name="company"
                            placeholder="Company (optional)"
                            value="{{ old('company') }}"
                            style="width: 100%; padding: 14px 16px; border: 1px solid {{ $errors->has('company') ? '#d9534f' : 'var(--line)' }}; border-radius: 14px; font-size: 1rem; background: #fff;"
                        >
                        @error('company')
                        <p style="margin-top: 8px; font-size: 0.92rem; color: #b42318;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <textarea
                            name="message"
                            rows="6"
                            placeholder="Tell us about your inquiry"
                            style="width: 100%; padding: 14px 16px; border: 1px solid {{ $errors->has('message') ? '#d9534f' : 'var(--line)' }}; border-radius: 14px; font-size: 1rem; background: #fff; resize: vertical;"
                        >{{ old('message') }}</textarea>
                        @error('message')
                        <p style="margin-top: 8px; font-size: 0.92rem; color: #b42318;">{{ $message }}</p>
                        @enderror
                    </div>

                    <button class="btn btn-primary" type="submit">
                        {{ site_content('contact_button_text', 'Send Inquiry') }}
                    </button>
                </form>
            </div>
        </div>
    </section>

@endsection
