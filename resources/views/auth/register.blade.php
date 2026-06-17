@extends('layouts.app')

@section('title', 'Feane - Create Account')

@section('styles')
<style>
  body { background: #f0f2f5; }
  .auth-wrapper {
    min-height: 100vh;
    display: flex;
    align-items: stretch;
  }
  .auth-left {
    flex: 1;
    background: linear-gradient(135deg, rgba(24,28,37,0.92) 0%, rgba(24,28,37,0.75) 100%),
                url('{{ asset("images/hero-bg.jpg") }}') center/cover no-repeat;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding: 60px 48px;
    text-align: center;
  }
  @media (max-width: 768px) { .auth-left { display: none; } }
  .auth-left .brand { font-size: 42px; font-weight: 800; color: #ffbe33; margin-bottom: 16px; }
  .auth-left h2 { color: #fff; font-weight: 700; font-size: 1.8rem; margin-bottom: 12px; }
  .auth-left p { color: rgba(255,255,255,0.65); font-size: 15px; }
  .auth-right {
    width: 480px;
    background: #fff;
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 50px 48px;
    flex-shrink: 0;
    overflow-y: auto;
  }
  @media (max-width: 768px) { .auth-right { width: 100%; padding: 40px 24px; } }
  .auth-right .form-title { font-size: 28px; font-weight: 800; color: #1a1f26; margin-bottom: 6px; }
  .auth-right .form-sub { color: #6c757d; font-size: 14px; margin-bottom: 28px; }
  .form-label { font-weight: 600; font-size: 14px; color: #1a1f26; margin-bottom: 6px; }
  .form-control {
    border-radius: 10px;
    border: 1.5px solid #e0e0e0;
    padding: 12px 16px;
    font-size: 14px;
    transition: border-color 0.2s;
  }
  .form-control:focus { border-color: #ffbe33; box-shadow: 0 0 0 3px rgba(255,190,51,0.15); }
  .btn-submit {
    width: 100%;
    background: #ffbe33;
    color: #1a1f26;
    border: none;
    border-radius: 10px;
    padding: 14px;
    font-size: 16px;
    font-weight: 700;
    transition: all 0.2s;
    cursor: pointer;
  }
  .btn-submit:hover { background: #e0a800; transform: translateY(-1px); box-shadow: 0 6px 20px rgba(255,190,51,0.35); }
</style>
@endsection

@section('hero_area')
<div class="auth-wrapper">
  <!-- Left Side -->
  <div class="auth-left">
    <div class="brand">Feane</div>
    <h2>Join Our Community!</h2>
    <p>Create your account to start ordering delicious food and book tables with ease.</p>
    <div class="mt-4" style="background: rgba(255,255,255,0.07); border-radius: 16px; padding: 24px;">
      <p style="color: rgba(255,255,255,0.8); font-size: 14px; margin: 0;">🍕 Access exclusive deals<br>📅 Easy table booking<br>🛒 Track your orders<br>✨ Personalized experience</p>
    </div>
  </div>

  <!-- Right Side - Form -->
  <div class="auth-right">
    <div class="form-title">Create Account</div>
    <div class="form-sub">Fill in your details to get started</div>

    <form action="{{ route('register') }}" method="POST">
      @csrf

      <div class="mb-3">
        <label for="name" class="form-label">Full Name</label>
        <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="John Doe" required value="{{ old('name') }}" autocomplete="name">
        @error('name')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">Email Address</label>
        <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="you@example.com" required value="{{ old('email') }}" autocomplete="email">
        @error('email')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Min. 6 characters" required autocomplete="new-password">
        @error('password')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-4">
        <label for="password_confirmation" class="form-label">Confirm Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Repeat your password" required autocomplete="new-password">
      </div>

      <button type="submit" class="btn-submit mb-3">Create Account</button>
    </form>

    <div class="text-center" style="font-size: 14px;">
      <span style="color: #6c757d;">Already have an account?</span>
      <a href="{{ route('login') }}" style="color: #ffbe33; font-weight: 700; text-decoration: none; margin-left: 6px;">Sign In</a>
    </div>

    <div class="text-center mt-4">
      <a href="{{ route('home') }}" style="color: #adb5bd; font-size: 13px; text-decoration: none;">
        ← Back to Home
      </a>
    </div>
  </div>
</div>
@endsection
