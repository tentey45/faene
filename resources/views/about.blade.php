@extends('layouts.app')

@section('title', 'Feane - About Us')

@section('styles')
<style>
  .page-hero {
    background: linear-gradient(135deg, rgba(24,28,37,0.93) 0%, rgba(24,28,37,0.75) 100%),
                url('{{ asset("images/hero-bg.jpg") }}') center/cover no-repeat;
    padding: 120px 0 60px;
    text-align: center;
  }
  .page-hero h1 { color: #fff; font-weight: 800; font-size: clamp(2rem, 4vw, 3.2rem); }
  .page-hero p { color: rgba(255,255,255,0.7); }
  .breadcrumb-item a { color: #ffbe33; text-decoration: none; }
  .breadcrumb-item.active { color: rgba(255,255,255,0.5); }
  .breadcrumb-item + .breadcrumb-item::before { color: rgba(255,255,255,0.3); }
  .feature-icon {
    width: 56px;
    height: 56px;
    background: rgba(255,190,51,0.12);
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    color: #ffbe33;
    margin-bottom: 14px;
  }
</style>
@endsection

@section('hero_area')
<div>
  @include('partials.header')
  <div class="page-hero">
    <div class="container">
      <h1>About Us</h1>
      <p class="mt-2 mb-3">Learn about our story and passion for great food</p>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb justify-content-center bg-transparent p-0">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
          <li class="breadcrumb-item active">About</li>
        </ol>
      </nav>
    </div>
  </div>
</div>
@endsection

@section('content')
<section style="padding: 80px 0;">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <img src="{{ asset('images/about-img.png') }}" alt="About Feane" class="img-fluid" style="border-radius: 20px;">
      </div>
      <div class="col-lg-6">
        <div class="mb-3">
          <span style="display: inline-block; background: rgba(255,190,51,0.12); color: #ffbe33; font-weight: 700; font-size: 13px; letter-spacing: 2px; text-transform: uppercase; padding: 4px 16px; border-radius: 20px;">Our Story</span>
        </div>
        <h2 style="font-size: 2.2rem; font-weight: 800; color: #1a1f26; margin-bottom: 16px;">We Are <span style="color: #ffbe33;">Feane</span></h2>
        <p style="color: #6c757d; line-height: 1.8; font-size: 15px;">
          There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to be sure there isn't anything embarrassing hidden in the middle of text.
        </p>
        <p style="color: #6c757d; line-height: 1.8; font-size: 15px;">
          Our mission is to serve fresh, high-quality, and delicious fast food with top-notch service in a friendly, comfortable environment. Whether you are ordering a burger, pizza, pasta, or french fries, we guarantee a premium experience.
        </p>
        <div class="row g-3 mt-2">
          <div class="col-sm-6">
            <div class="feature-icon"><i class="fa fa-leaf"></i></div>
            <h6 style="font-weight: 700; color: #1a1f26;">Fresh Ingredients</h6>
            <p style="font-size: 13px; color: #6c757d; margin: 0;">Only the finest locally-sourced ingredients.</p>
          </div>
          <div class="col-sm-6">
            <div class="feature-icon"><i class="fa fa-trophy"></i></div>
            <h6 style="font-weight: 700; color: #1a1f26;">Award-Winning</h6>
            <p style="font-size: 13px; color: #6c757d; margin: 0;">Recognized for quality and taste excellence.</p>
          </div>
        </div>
        <div class="mt-4">
          <a href="{{ route('menu') }}" style="display: inline-block; background: #ffbe33; color: #1a1f26; font-weight: 700; border-radius: 30px; padding: 14px 36px; text-decoration: none; font-size: 15px; transition: all 0.2s;" onmouseover="this.style.background='#e0a800'" onmouseout="this.style.background='#ffbe33'">
            Explore Our Menu →
          </a>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
