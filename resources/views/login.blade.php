{{-- resources/views/auth/login.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"/>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Plus Jakarta Sans', sans-serif; min-height: 100vh; display: flex; background: #0f1117; }
    .left-panel { width: 45%; background: #1a1f2e; display: flex; flex-direction: column; justify-content: center; padding: 60px; position: relative; border-right: 1px solid #1e2336; }
    .left-panel::before { content: ''; position: absolute; top: -120px; left: -120px; width: 400px; height: 400px; background: radial-gradient(circle, rgba(16,185,129,0.15) 0%, transparent 70%); border-radius: 50%; }
    .brand { display: flex; align-items: center; gap: 10px; margin-bottom: 60px; position: relative; z-index: 1; }
    .brand-icon { width: 40px; height: 40px; background: linear-gradient(135deg, #6366f1, #8b5cf6); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 18px; color: white; }
    .brand-name { font-size: 18px; font-weight: 700; color: #fff; }
    .left-content { position: relative; z-index: 1; }
    .left-content h1 { font-size: 38px; font-weight: 700; color: #fff; line-height: 1.2; margin-bottom: 16px; letter-spacing: -0.8px; }
    .left-content h1 span { background: linear-gradient(90deg, #10b981, #34d399); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    .left-content p { color: #6b7280; font-size: 15px; line-height: 1.7; max-width: 320px; }
    .info-card { margin-top: 40px; background: #0f1117; border: 1px solid #1e2336; border-radius: 12px; padding: 18px; max-width: 320px; }
    .info-card p { font-size: 13px; color: #6b7280; margin: 0; line-height: 1.6; }
    .info-card strong { color: #9ca3af; font-weight: 500; }
    .right-panel { flex: 1; display: flex; align-items: center; justify-content: center; padding: 40px; }
    .form-card { width: 100%; max-width: 400px; }
    .form-card h2 { font-size: 26px; font-weight: 700; color: #f9fafb; letter-spacing: -0.5px; margin-bottom: 6px; }
    .subtitle { color: #6b7280; font-size: 14px; margin-bottom: 32px; }
    .subtitle a { color: #6366f1; text-decoration: none; font-weight: 500; }
    .field-group { margin-bottom: 18px; }
    .field-group label { display: block; font-size: 13px; font-weight: 500; color: #d1d5db; margin-bottom: 7px; }
    .label-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 7px; }
    .label-row label { margin-bottom: 0; font-size: 13px; font-weight: 500; color: #d1d5db; }
    .forgot { font-size: 12px; color: #6366f1; text-decoration: none; font-weight: 500; }
    .forgot:hover { text-decoration: underline; }
    .input-wrap { position: relative; }
    .input-wrap .fi { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #4b5563; font-size: 15px; pointer-events: none; }
    .input-wrap input { width: 100%; background: #1a1f2e; border: 1px solid #1e2336; border-radius: 10px; padding: 11px 14px 11px 40px; color: #f9fafb; font-size: 14px; font-family: inherit; transition: border-color 0.2s, box-shadow 0.2s; outline: none; }
    .input-wrap input::placeholder { color: #374151; }
    .input-wrap input:focus { border-color: #10b981; box-shadow: 0 0 0 3px rgba(16,185,129,0.10); }
    .input-wrap input.is-invalid { border-color: #ef4444 !important; }
    .toggle-pass { position: absolute; right: 14px; top: 50%; transform: translateY(-50%); color: #4b5563; font-size: 15px; cursor: pointer; }
    .toggle-pass:hover { color: #9ca3af; }
    .remember-row { display: flex; align-items: center; gap: 8px; margin-bottom: 24px; }
    .remember-row input[type="checkbox"] { width: 16px; height: 16px; accent-color: #10b981; cursor: pointer; }
    .remember-row label { font-size: 13px; color: #6b7280; cursor: pointer; margin: 0; }
    .btn-submit { width: 100%; padding: 12px; background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; border-radius: 10px; font-size: 14px; font-weight: 600; font-family: inherit; cursor: pointer; transition: opacity 0.2s, transform 0.15s; }
    .btn-submit:hover { opacity: 0.9; transform: translateY(-1px); }
    .error-msg { font-size: 12px; color: #f87171; margin-top: 5px; }
    .alert-error { background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.25); border-radius: 8px; padding: 10px 14px; margin-bottom: 20px; font-size: 13px; color: #fca5a5; }
    @media (max-width: 768px) { .left-panel { display: none; } .right-panel { padding: 24px; } }
  </style>
</head>
<body>

  <div class="left-panel">
    <div class="brand">
      <div class="brand-icon"><i class="bi bi-lightning-charge-fill"></i></div>
      <span class="brand-name">AuthApp</span>
    </div>
    <div class="left-content">
      <h1>Welcome<br/><span>back.</span></h1>
      <p>Sign in to your account to continue where you left off.</p>
      <div class="info-card">
        <p><strong>Session-based auth —</strong> login করলে server এ session তৈরি হয় এবং browser এ cookie পাঠানো হয়।</p>
      </div>
    </div>
  </div>

  <div class="right-panel">
    <div class="form-card">
      <h2>Sign in</h2>
      <p class="subtitle">New here? <a href="{{ route('register') }}">Create an account</a></p>

      @if ($errors->has('email'))
        <div class="alert-error">
          <i class="bi bi-exclamation-circle me-1"></i>
          {{ $errors->first('email') }}
        </div>
      @endif

      @if (session('error'))
        <div class="alert-error">
          <i class="bi bi-exclamation-circle me-1"></i>
          {{ session('error') }}
        </div>
      @endif

      <form method="POST" action="{{ route('loginMatch') }}">
        @csrf

        <div class="field-group">
          <label for="email">Email Address</label>
          <div class="input-wrap">
            <i class="bi bi-envelope fi"></i>
            <input type="email" id="email" name="email"
              placeholder="rahim@email.com"
              value="{{ old('email') }}"
              class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
              required autofocus/>
          </div>
        </div>

        <div class="field-group">
          <div class="label-row">
            <label for="password">Password</label>
            <a href="#" class="forgot">Forgot password?</a>
          </div>
          <div class="input-wrap">
            <i class="bi bi-lock fi"></i>
            <input type="password" id="password" name="password"
              placeholder="Your password"
              class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
              required/>
            <i class="bi bi-eye toggle-pass" onclick="togglePass()"></i>
          </div>
          @error('password')
            <p class="error-msg">{{ $message }}</p>
          @enderror
        </div>

        <div class="remember-row">
          <input type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}/>
          <label for="remember">Remember me</label>
        </div>

        <button type="submit" class="btn-submit">
          <i class="bi bi-box-arrow-in-right me-1"></i>Sign In
        </button>
      </form>
    </div>
  </div>

  <script>
    function togglePass() {
      const inp  = document.getElementById('password');
      const icon = document.querySelector('.toggle-pass');
      if (inp.type === 'password') { inp.type = 'text'; icon.className = 'bi bi-eye-slash toggle-pass'; }
      else { inp.type = 'password'; icon.className = 'bi bi-eye toggle-pass'; }
    }
  </script>
</body>
</html>