{{-- resources/views/auth/register.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Register</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"/>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Plus Jakarta Sans', sans-serif; min-height: 100vh; display: flex; background: #0f1117; }
    .left-panel { width: 45%; background: #1a1f2e; display: flex; flex-direction: column; justify-content: center; padding: 60px; position: relative; border-right: 1px solid #1e2336; }
    .left-panel::before { content: ''; position: absolute; top: -120px; left: -120px; width: 400px; height: 400px; background: radial-gradient(circle, rgba(99,102,241,0.18) 0%, transparent 70%); border-radius: 50%; }
    .brand { display: flex; align-items: center; gap: 10px; margin-bottom: 60px; position: relative; z-index: 1; }
    .brand-icon { width: 40px; height: 40px; background: linear-gradient(135deg, #6366f1, #8b5cf6); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 18px; color: white; }
    .brand-name { font-size: 18px; font-weight: 700; color: #fff; }
    .left-content { position: relative; z-index: 1; }
    .left-content h1 { font-size: 38px; font-weight: 700; color: #fff; line-height: 1.2; margin-bottom: 16px; letter-spacing: -0.8px; }
    .left-content h1 span { background: linear-gradient(90deg, #6366f1, #a78bfa); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    .left-content p { color: #6b7280; font-size: 15px; line-height: 1.7; max-width: 320px; }
    .feature-item { display: flex; align-items: center; gap: 12px; margin-top: 16px; }
    .feature-dot { width: 8px; height: 8px; background: linear-gradient(135deg, #6366f1, #a78bfa); border-radius: 50%; flex-shrink: 0; }
    .feature-item span { color: #9ca3af; font-size: 14px; }
    .right-panel { flex: 1; display: flex; align-items: center; justify-content: center; padding: 40px; }
    .form-card { width: 100%; max-width: 420px; }
    .form-card h2 { font-size: 26px; font-weight: 700; color: #f9fafb; letter-spacing: -0.5px; margin-bottom: 6px; }
    .subtitle { color: #6b7280; font-size: 14px; margin-bottom: 32px; }
    .subtitle a { color: #6366f1; text-decoration: none; font-weight: 500; }
    .field-group { margin-bottom: 18px; }
    .field-group label { display: block; font-size: 13px; font-weight: 500; color: #d1d5db; margin-bottom: 7px; }
    .input-wrap { position: relative; }
    .input-wrap .fi { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #4b5563; font-size: 15px; pointer-events: none; }
    .input-wrap input { width: 100%; background: #1a1f2e; border: 1px solid #1e2336; border-radius: 10px; padding: 11px 14px 11px 40px; color: #f9fafb; font-size: 14px; font-family: inherit; transition: border-color 0.2s, box-shadow 0.2s; outline: none; }
    .input-wrap input::placeholder { color: #374151; }
    .input-wrap input:focus { border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99,102,241,0.12); }
    .input-wrap input.is-invalid { border-color: #ef4444 !important; }
    .toggle-pass { position: absolute; right: 14px; top: 50%; transform: translateY(-50%); color: #4b5563; font-size: 15px; cursor: pointer; }
    .toggle-pass:hover { color: #9ca3af; }
    .strength-bar { display: flex; gap: 4px; margin-top: 8px; }
    .strength-bar span { flex: 1; height: 3px; background: #1e2336; border-radius: 2px; transition: background 0.3s; }
    .s-weak { background: #ef4444 !important; }
    .s-medium { background: #f59e0b !important; }
    .s-strong { background: #10b981 !important; }
    .strength-label { font-size: 11px; color: #6b7280; margin-top: 4px; }
    .btn-submit { width: 100%; padding: 12px; background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white; border: none; border-radius: 10px; font-size: 14px; font-weight: 600; font-family: inherit; cursor: pointer; margin-top: 8px; transition: opacity 0.2s, transform 0.15s; }
    .btn-submit:hover { opacity: 0.9; transform: translateY(-1px); }
    .terms { font-size: 12px; color: #4b5563; text-align: center; margin-top: 16px; line-height: 1.6; }
    .terms a { color: #6366f1; text-decoration: none; }
    .error-msg { font-size: 12px; color: #f87171; margin-top: 5px; }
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
      <h1>Start your<br/><span>journey</span> today.</h1>
      <p>Create your account and get access to all features.</p>
      <div style="margin-top: 40px;">
        <div class="feature-item"><div class="feature-dot"></div><span>Secure session-based authentication</span></div>
        <div class="feature-item"><div class="feature-dot"></div><span>Password hashed with bcrypt</span></div>
        <div class="feature-item"><div class="feature-dot"></div><span>Protected routes with middleware</span></div>
      </div>
    </div>
  </div>

  <div class="right-panel">
    <div class="form-card">
      <h2>Create account</h2>
      <p class="subtitle">Already have an account? <a href="{{ route('login') }}">Sign in</a></p>

      @if ($errors->any())
        <div style="background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.25); border-radius: 8px; padding: 10px 14px; margin-bottom: 20px;">
          @foreach ($errors->all() as $error)
            <p style="font-size: 13px; color: #fca5a5; margin: 2px 0;">
              <i class="bi bi-exclamation-circle me-1"></i>{{ $error }}
            </p>
          @endforeach
        </div>
      @endif

      <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="field-group">
          <label for="name">Full Name</label>
          <div class="input-wrap">
            <i class="bi bi-person fi"></i>
            <input type="text" id="name" name="name"
              placeholder="Rahim Uddin"
              value="{{ old('name') }}"
              class="{{ $errors->has('name') ? 'is-invalid' : '' }}"
              required/>
          </div>
          @error('name')
            <p class="error-msg">{{ $message }}</p>
          @enderror
        </div>

        <div class="field-group">
          <label for="email">Email Address</label>
          <div class="input-wrap">
            <i class="bi bi-envelope fi"></i>
            <input type="email" id="email" name="email"
              placeholder="rahim@email.com"
              value="{{ old('email') }}"
              class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
              required/>
          </div>
          @error('email')
            <p class="error-msg">{{ $message }}</p>
          @enderror
        </div>

        <div class="field-group">
          <label for="password">Password</label>
          <div class="input-wrap">
            <i class="bi bi-lock fi"></i>
            <input type="password" id="password" name="password"
              placeholder="Min. 8 characters"
              class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
              oninput="checkStrength()"
              required/>
            <i class="bi bi-eye toggle-pass" onclick="togglePass('password', this)"></i>
          </div>
          <div class="strength-bar">
            <span id="s1"></span><span id="s2"></span>
            <span id="s3"></span><span id="s4"></span>
          </div>
          <div class="strength-label" id="strength-label"></div>
          @error('password')
            <p class="error-msg">{{ $message }}</p>
          @enderror
        </div>

        <div class="field-group">
          <label for="password_confirmation">Confirm Password</label>
          <div class="input-wrap">
            <i class="bi bi-lock-fill fi"></i>
            <input type="password" id="password_confirmation"
              name="password_confirmation"
              placeholder="Re-enter your password"
              required/>
            <i class="bi bi-eye toggle-pass" onclick="togglePass('password_confirmation', this)"></i>
          </div>
        </div>

        <button type="submit" class="btn-submit">
          <i class="bi bi-person-check me-1"></i>Create Account
        </button>

        <p class="terms">
          By registering, you agree to our
          <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>.
        </p>
      </form>
    </div>
  </div>

  <script>
    function togglePass(id, icon) {
      const inp = document.getElementById(id);
      if (inp.type === 'password') { inp.type = 'text'; icon.className = 'bi bi-eye-slash toggle-pass'; }
      else { inp.type = 'password'; icon.className = 'bi bi-eye toggle-pass'; }
    }
    function checkStrength() {
      const val = document.getElementById('password').value;
      const bars = [document.getElementById('s1'), document.getElementById('s2'), document.getElementById('s3'), document.getElementById('s4')];
      const label = document.getElementById('strength-label');
      bars.forEach(b => b.className = '');
      if (!val) { label.textContent = ''; return; }
      let score = 0;
      if (val.length >= 8) score++;
      if (/[A-Z]/.test(val)) score++;
      if (/[0-9]/.test(val)) score++;
      if (/[^A-Za-z0-9]/.test(val)) score++;
      const cls = score <= 1 ? 's-weak' : score <= 2 ? 's-medium' : 's-strong';
      const txt = score <= 1 ? 'Weak' : score <= 2 ? 'Medium' : score === 3 ? 'Strong' : 'Very strong';
      const clr = score <= 1 ? '#ef4444' : score <= 2 ? '#f59e0b' : '#10b981';
      for (let i = 0; i < score; i++) bars[i].className = cls;
      label.textContent = txt; label.style.color = clr;
    }
  </script>
</body>
</html>