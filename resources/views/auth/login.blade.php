@extends('layouts.app')

@section('title', 'Feane - Login')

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
    padding: 60px 48px;
    flex-shrink: 0;
  }
  @media (max-width: 768px) { .auth-right { width: 100%; padding: 40px 24px; } }
  .auth-right .form-title { font-size: 28px; font-weight: 800; color: #1a1f26; margin-bottom: 6px; }
  .auth-right .form-sub { color: #6c757d; font-size: 14px; margin-bottom: 32px; }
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
    <h2>Welcome Back!</h2>
    <p>Login to access your account, track orders, and book your table with ease.</p>
  </div>

  <!-- Right Side - Form -->
  <div class="auth-right">
    <div class="form-title">Sign In</div>
    <div class="form-sub">Enter your credentials to access your account</div>

    <form action="{{ route('login') }}" method="POST">
      @csrf

      <div class="mb-3">
        <label for="email" class="form-label">Email Address</label>
        <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="you@example.com" required value="{{ old('email') }}" autocomplete="email">
        @error('email')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required autocomplete="current-password">
      </div>

      <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="form-check">
          <input type="checkbox" name="remember" class="form-check-input" id="remember">
          <label class="form-check-label" for="remember" style="font-size: 14px; color: #6c757d;">Remember me</label>
        </div>
      </div>

      <button type="submit" class="btn-submit mb-3">Sign In</button>
    </form>

    <div class="text-center" style="font-size: 14px;">
      <span style="color: #6c757d;">Don't have an account?</span>
      <a href="{{ route('register') }}" style="color: #ffbe33; font-weight: 700; text-decoration: none; margin-left: 6px;">Create Account</a>
    </div>

    <div class="text-center mt-4">
      <a href="{{ route('home') }}" style="color: #adb5bd; font-size: 13px; text-decoration: none;">
        ← Back to Home
      </a>
    </div>
  </div>
</div>
@endsection
