@extends('layout.master-layout')
@section('content')
<!-- AUTH SECTION -->
<section class="auth-section" style="background:var(--gradient-soft)">
  <div class="container">
    <div class="auth-card w-100">
      <div class="auth-header">
        <div style="font-size:3rem;margin-bottom:0.5rem">🎀</div>
        <h2>Welcome Back!</h2>
        <p>Sign in to continue your decoration journey</p>
      </div>
      <div class="auth-body">
        <form id="" method="POST" action="{{ route('login') }}">
          @csrf 
          <div class="mb-3">
            <label class="form-label">Email Address</label>
            <div class="input-group-custom">
              <i class="bi bi-envelope"></i>
              <input type="text" name="email" id="loginEmail" class="form-control-custom" placeholder="your@email.com" required>
            </div>
             @error('email')
                  <small class="text-danger">{{ $message }}</small>
              @enderror
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <div class="input-group-custom">
              <i class="bi bi-lock"></i>
              <input type="password" name="password" id="loginPassword" class="form-control-custom" placeholder="Enter your password">
               @error('password')
                  <small class="text-danger">{{ $message }}</small>
              @enderror
            </div>
          </div>
          <div class="d-flex justify-content-between align-items-center mb-3">
            <a href="#" style="color:var(--primary);font-size:0.85rem;font-weight:700">Forgot Password?</a>
          </div>
          <button type="submit" class="btn-auth">
            <i class="bi bi-box-arrow-in-right"></i> Login
          </button>
        </form>

        <div class="divider-or">or continue with</div>
        
        <div class="d-flex gap-2 mb-3">
          <button onclick="document.getElementById('loginEmail').value='demo@decomagic.in';document.getElementById('loginPassword').value='demo123'" style="flex:1;border:2px solid var(--border);border-radius:var(--radius-pill);padding:0.6rem;font-weight:700;font-size:0.85rem;cursor:pointer;background:#fff;display:flex;align-items:center;justify-content:center;gap:0.4rem;transition:all 0.2s" onmouseover="this.style.borderColor='var(--primary)'" onmouseout="this.style.borderColor='var(--border)'">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/c/c1/Google_%22G%22_logo.svg/24px-Google_%22G%22_logo.svg.png" width="18"> Google
          </button>
          <button style="flex:1;border:2px solid var(--border);border-radius:var(--radius-pill);padding:0.6rem;font-weight:700;font-size:0.85rem;cursor:pointer;background:#fff;display:flex;align-items:center;justify-content:center;gap:0.4rem;transition:all 0.2s" onmouseover="this.style.borderColor='var(--primary)'" onmouseout="this.style.borderColor='var(--border)'">
            <i class="bi bi-phone" style="color:var(--primary)"></i> OTP
          </button>
        </div>

        <div class="auth-switch">
          Don't have an account? <a href="{{route('signup')}}">Create Account</a>
        </div>

        <div style="text-align:center;margin-top:1rem;padding:0.7rem;background:var(--gradient-soft);border-radius:var(--radius-sm);font-size:0.82rem;color:var(--text-muted)">
          <strong>Demo:</strong> Enter any email + password to login
        </div>
      </div>
    </div>
  </div>
</section>

<div id="toastContainer" class="toast-container-custom"></div>


@endsection
