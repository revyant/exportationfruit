@extends('layouts.app')

@section('title', 'Contact')

@section('content')
    <section class="hero" style="padding-bottom: 42px;">
        <div class="container" style="max-width: 900px;">
            <span class="section-eyebrow">Contact</span>
            <h1>Let’s discuss your sourcing requirements.</h1>
            <p class="section-text" style="margin-top: 18px;">
                Get in touch with Tredla Foods Co. to learn more about our product range,
                market coverage, and how we can support your business with processed fruit products.
            </p>
        </div>
    </section>

    <section>
        <div class="container split-section" style="align-items: start;">
            <div>
                <span class="section-eyebrow">Get in touch</span>
                <h2 class="section-title">We’re here to support your business inquiries.</h2>
                <p class="section-text">
                    Whether you are looking for product information, sourcing options,
                    or a reliable supply partner, our team is ready to help.
                </p>

                <div class="feature-list" style="margin-top: 32px;">
                    <div class="feature-item">
                        <h3>Email</h3>
                        <p>info@tredlafoods.com</p>
                    </div>

                    <div class="feature-item">
                        <h3>Phone</h3>
                        <p>+00 123 456 789</p>
                    </div>

                    <div class="feature-item">
                        <h3>Markets</h3>
                        <p>Serving international buyers with a strong focus on Europe.</p>
                    </div>
                </div>
            </div>

            <div class="card" style="padding: 0; overflow: hidden;">
                <div class="card-body" style="padding: 32px;">
                    <span class="section-eyebrow">Inquiry form</span>
                    <h2 style="font-size: 2rem; color: var(--forest-dark); margin-bottom: 14px;">
                        Send us a message
                    </h2>
                    <p class="section-text" style="margin-bottom: 28px;">
                        Tell us a bit about your inquiry and we’ll get back to you as soon as possible.
                    </p>

                    <form>
                        <div style="display: grid; gap: 18px;">
                            <div>
                                <label for="name" style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--forest-dark);">
                                    Full Name
                                </label>
                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    placeholder="Your name"
                                    style="width: 100%; padding: 14px 16px; border: 1px solid var(--line); border-radius: 14px; font-size: 1rem; background: #fff;"
                                >
                            </div>

                            <div>
                                <label for="email" style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--forest-dark);">
                                    Email Address
                                </label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    placeholder="your@email.com"
                                    style="width: 100%; padding: 14px 16px; border: 1px solid var(--line); border-radius: 14px; font-size: 1rem; background: #fff;"
                                >
                            </div>

                            <div>
                                <label for="company" style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--forest-dark);">
                                    Company
                                </label>
                                <input
                                    type="text"
                                    id="company"
                                    name="company"
                                    placeholder="Company name"
                                    style="width: 100%; padding: 14px 16px; border: 1px solid var(--line); border-radius: 14px; font-size: 1rem; background: #fff;"
                                >
                            </div>

                            <div>
                                <label for="message" style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--forest-dark);">
                                    Message
                                </label>
                                <textarea
                                    id="message"
                                    name="message"
                                    rows="6"
                                    placeholder="Tell us about your inquiry"
                                    style="width: 100%; padding: 14px 16px; border: 1px solid var(--line); border-radius: 14px; font-size: 1rem; background: #fff; resize: vertical;"
                                ></textarea>
                            </div>

                            <div>
                                <button type="submit" class="btn btn-primary" style="border: none; cursor: pointer;">
                                    Send Inquiry
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section class="soft-section section-glow">
        <div class="container">
            <span class="section-eyebrow">Business inquiries</span>
            <h2 class="section-title">A reliable point of contact for international trade.</h2>
            <p class="section-text">
                We welcome inquiries from importers, distributors, and industrial buyers seeking
                processed fruit products and dependable sourcing solutions.
            </p>
        </div>
    </section>
@endsection
