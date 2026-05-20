@extends('layouts.app')
@section('content')

@include('pages.pagesBanner')

<section class="contact-page-bw section">
    <div class="container-fluid-custom">
        <div class="contact-page-bw__grid">
            <div class="contact-page-bw__form-wrapper reveal">
                <span class="section-eyebrow">Get in touch</span>
                <h2>Contact Us</h2>
                <p>Our team would love to hear from you!</p>
                
                <form name="contact_form" method="post" action="{{ route('contact.submit') }}" class="contact-page-bw__form">
                    @csrf
                    @if(session('success'))
                        <div class="alert-bw alert-bw--success">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert-bw alert-bw--error">{{ session('error') }}</div>
                    @endif
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="inputFirstName">First Name</label>
                            <input type="text" name="firstName" id="inputFirstName" required>
                        </div>
                        <div class="form-group">
                            <label for="inputLastName">Last Name</label>
                            <input type="text" name="lastName" id="inputLastName" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="exampleInputEmail1">Email address</label>
                        <input type="email" name="email" id="exampleInputEmail1" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="inputPhoneNumber">Phone Number</label>
                        <input type="text" name="number" id="inputPhoneNumber" maxlength="10" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="inputMessage">Message</label>
                        <textarea name="message" id="inputMessage" placeholder="Enter Your Message Here" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn-bw btn-bw--primary" name="send">Send Message</button>
                </form>
            </div>
            <div class="contact-page-bw__map reveal reveal-delay-2">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3532.205014280057!2d85.31252411490154!3d27.710955682790363!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb1901f44eed09%3A0x275893cc2b955573!2sWhite%20Hat!5e0!3m2!1sen!2snp!4v1668674022070!5m2!1sen!2snp" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>
</section>

@include('pages.workBanner')

@endsection
