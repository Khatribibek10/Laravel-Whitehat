@extends('layouts.app')
@section('content')

@include('pages.pagesBanner')

<section class="contact-page-section">
    <div class="container-custom">
        <div class="contact-grid">
            <div class="contact-form-col">
                <div class="contact-form-wrapper">
                    <span class="section-label">Get in touch</span>
                    <h2>Contact Us</h2>
                    <p>Our team would love to hear from you!</p>
                    
                    <form name="contact_form" method="post" action="{{ route('contact.submit') }}">
                        @csrf
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        @if(session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="inputFirstName">First Name</label>
                                <input type="text" class="form-control" name="firstName" id="inputFirstName" required>
                            </div>
                            <div class="form-group">
                                <label for="inputLastName">Last Name</label>
                                <input type="text" class="form-control" name="lastName" id="inputLastName" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="exampleInputEmail1">Email address</label>
                            <input type="email" class="form-control" name="email" id="exampleInputEmail1" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="inputPhoneNumber">Phone Number</label>
                            <input type="text" maxlength="10" class="form-control" name="number" id="inputPhoneNumber" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="inputMessage">Message</label>
                            <textarea class="form-control" name="message" placeholder="Enter Your Message Here" id="messageArea" required></textarea>
                        </div>
                        
                        <button type="submit" class="btn-submit" name="send">Send Message</button>
                    </form>
                </div>
            </div>
            <div class="contact-map-col">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3532.205014280057!2d85.31252411490154!3d27.710955682790363!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb1901f44eed09%3A0x275893cc2b955573!2sWhite%20Hat!5e0!3m2!1sen!2snp!4v1668674022070!5m2!1sen!2snp" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>
</section>

@include('pages.workBanner')

@endsection