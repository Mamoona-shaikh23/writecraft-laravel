@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
<main>
    <section class="contact-area">
        <h2 class="section-title">Get In Touch</h2>
        <div class="contact-container">
            <form action="{{ url('/contact') }}" method="POST" class="contact-form">
                @csrf
                <div class="form-group">
                    <label for="name">Your Name</label>
                    <input type="text" id="name" name="name" class="form-control" placeholder="Enter your full name" required>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" required>
                </div>
                
                <div class="form-group">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" class="form-control" rows="5" placeholder="Your message..." required></textarea>
                </div>

                <button type="submit" class="primary-btn form-btn">Send Message</button> 
            </form>
        </div>
    </section>
</main>
@endsection