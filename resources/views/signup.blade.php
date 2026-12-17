@extends('layout.master-layout')
@section('content')
<!-- AUTH SECTION -->
<section class="auth-section" style="background:var(--gradient-soft)">
  <div class="container">
    <div class="auth-card w-100">
      <div class="auth-header" style="background:linear-gradient(135deg,#ec4899,#7c3aed)">
        <div style="font-size:3rem;margin-bottom:0.5rem">🎉</div>
        <h2>Join DecoMagic!</h2>
        <p>Create your account and start planning your perfect event</p>
      </div>
      <div class="auth-body">
        @session('success')
            {{ $value }}
        @endsession
        <form id="" method="POST" action="{{ route('signup') }}" >
          @csrf
          <div class="mb-3">
            <label class="form-label">Full Name</label>
            <div class="input-group-custom">
              <i class="bi bi-person"></i>
              <input type="text" id="signupName" name="name" class="form-control-custom" placeholder="Your full name" >
              @error('name')
                  <small class="text-danger">{{ $message }}</small>
              @enderror
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Email Address</label>
            <div class="input-group-custom">
              <i class="bi bi-envelope"></i>
              <input type="text" name="email" id="signupEmail" class="form-control-custom" placeholder="your@email.com" >
              @error('email')
                  <small class="text-danger">{{ $message }}</small>
              @enderror
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Phone Number</label>
            <div class="input-group-custom">
              <i class="bi bi-telephone"></i>
              <input type="tel" name="phone" id="signupPhone" class="form-control-custom" placeholder="+91 98765 43210">
              @error('phone')
                  <small class="text-danger">{{ $message }}</small>
              @enderror
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <div class="input-group-custom">
              <i class="bi bi-lock"></i>
              <input type="password" name="password" id="signupPassword" class="form-control-custom" placeholder="Create a strong password" >
              @error('password')
                  <small class="text-danger">{{ $message }}</small>
              @enderror
            </div>
          </div>
          <div class="mb-3">
            <label style="display:flex;align-items:flex-start;gap:0.5rem;font-size:0.85rem;cursor:pointer">
              <input type="checkbox" style="accent-color:var(--primary);margin-top:2px" >
              I agree to the <a href="#" style="color:var(--primary)">Terms of Service</a> and <a href="#" style="color:var(--primary)">Privacy Policy</a>
            </label>
          </div>
          <button type="submit" class="btn-auth" style="background:linear-gradient(135deg,#ec4899,#7c3aed)">
            <i class="bi bi-person-plus"></i> Create Account
          </button>
        </form>

        <div class="divider-or">or sign up with</div>
        <button style="width:100%;border:2px solid var(--border);border-radius:var(--radius-pill);padding:0.7rem;font-weight:700;font-size:0.88rem;cursor:pointer;background:#fff;display:flex;align-items:center;justify-content:center;gap:0.5rem" onmouseover="this.style.borderColor='var(--primary)'" onmouseout="this.style.borderColor='var(--border)'">
          <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/c/c1/Google_%22G%22_logo.svg/24px-Google_%22G%22_logo.svg.png" width="20"> Continue with Google
        </button>

        <div class="auth-switch" style="margin-top:1.2rem">
          Already have an account? <a href="login.html">Login</a>
        </div>
      </div>
    </div>
  </div>
</section>

<div id="toastContainer" class="toast-container-custom"></div>


@endsection
