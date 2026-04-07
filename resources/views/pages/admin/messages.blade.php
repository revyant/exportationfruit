@extends('layouts.app')

@section('title', 'Messages - Tredla Foods Co.')

@section('content')
    <section class="soft-section">
        <div class="container">
            <span class="section-eyebrow">Admin</span>
            <h1 class="section-title">Contact Messages</h1>
            <p class="section-text">
                View inquiries submitted through the website contact form.
            </p>

            <div style="margin-top: 40px; display: grid; gap: 20px;">
                @forelse($messages as $message)
                    <div class="card">
                        <div class="card-body">
                            <div style="display: flex; justify-content: space-between; gap: 20px; flex-wrap: wrap; margin-bottom: 14px;">
                                <div>
                                    <h3 style="margin-bottom: 6px;">{{ $message->name }}</h3>
                                    <p><strong>Email:</strong> {{ $message->email }}</p>
                                    <p><strong>Company:</strong> {{ $message->company ?: '—' }}</p>
                                </div>

                                <div style="color: var(--text-soft); font-size: 0.95rem;">
                                    {{ $message->created_at->format('d M Y, H:i') }}
                                </div>
                            </div>

                            <div style="margin-top: 16px;">
                                <p style="white-space: pre-line;">{{ $message->message }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="card">
                        <div class="card-body">
                            <p>No messages yet.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
