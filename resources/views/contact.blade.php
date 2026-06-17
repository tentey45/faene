@extends('layouts.app')

@section('title', 'Feane - Contact Us')

@section('hero_area')
<div class="hero_area sub_pages">
  <div class="bg-box">
    <img src="{{ asset('images/hero-bg.jpg') }}" alt="">
  </div>
  @include('partials.header')
</div>
@endsection

@section('content')
  <!-- book section (used as Contact/Feedback form) -->
  <section class="book_section layout_padding">
    <div class="container">
      <div class="heading_container">
        <h2>Get In Touch</h2>
      </div>
      <div class="row">
        <div class="col-md-6">
          <div class="form_container">
            <form action="#" method="GET" onsubmit="event.preventDefault(); alert('Message sent successfully!');">
              <div>
                <input type="text" class="form-control" placeholder="Your Name" required />
              </div>
              <div>
                <input type="email" class="form-control" placeholder="Your Email" required />
              </div>
              <div>
                <input type="text" class="form-control" placeholder="Subject" required />
              </div>
              <div>
                <textarea class="form-control" placeholder="Message" rows="5" required style="border-radius: 5px; border: 1px solid #ccc; padding: 10px;"></textarea>
              </div>
              <div class="btn_box">
                <button type="submit">Send Message</button>
              </div>
            </form>
          </div>
        </div>
        <div class="col-md-6">
          <div class="map_container ">
            <div id="googleMap"></div>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
