<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>FieldKonnect Login</title>
  <link rel="icon" type="image/png" href="{{ url('/').'/'.asset('assets/img/favicon.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@2.47.0/tabler-icons.min.css">
  <style>
    :root{--brand:#2563eb;--brand2:#1d4ed8;--ink:#0b1324;--muted:#64748b;--line:#e2e8f0;--soft:#f8fafc;--danger:#e11d48;--ease:cubic-bezier(.22,.8,.25,1)}
    *{box-sizing:border-box}
    html,body{height:100%;margin:0}
    body{font-family:'Inter',-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;color:var(--ink);background:#fff;-webkit-font-smoothing:antialiased}
    .lg{display:grid;grid-template-columns:minmax(0,1.1fr) minmax(0,1fr);min-height:100vh}

    /* ---------- left: brand panel ---------- */
    .lg-art{position:relative;overflow:hidden;color:#fff;padding:44px 52px;display:flex;flex-direction:column;justify-content:space-between;isolation:isolate;
      background:linear-gradient(160deg,rgba(11,19,36,.92) 0%,rgba(23,37,84,.86) 55%,rgba(37,99,235,.78) 100%),url("{{ url('/').'/'.asset('assets/img/login.png') }}") center/cover no-repeat}
    .lg-art::before,.lg-art::after{content:"";position:absolute;border-radius:50%;filter:blur(70px);z-index:-1;animation:float 14s ease-in-out infinite}
    .lg-art::before{width:420px;height:420px;background:#3b82f6;opacity:.35;top:-120px;right:-120px}
    .lg-art::after{width:360px;height:360px;background:#06b6d4;opacity:.22;bottom:-140px;left:-100px;animation-delay:-7s}
    .lg-grid{position:absolute;inset:0;z-index:-1;opacity:.12;background-image:linear-gradient(rgba(255,255,255,.5) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.5) 1px,transparent 1px);background-size:44px 44px;-webkit-mask-image:radial-gradient(circle at 30% 40%,#000 0,transparent 70%);mask-image:radial-gradient(circle at 30% 40%,#000 0,transparent 70%)}
    @keyframes float{0%,100%{transform:translate(0,0)}50%{transform:translate(30px,40px)}}

    .lg-brand{display:inline-flex;align-items:center;gap:10px;background:rgba(255,255,255,.95);padding:10px 16px;border-radius:14px;box-shadow:0 10px 30px -12px rgba(0,0,0,.5);animation:up .6s var(--ease) both}
    .lg-brand img{height:34px;display:block}
    .lg-copy{max-width:520px}
    .lg-chip{display:inline-flex;align-items:center;gap:6px;font-size:12px;font-weight:600;letter-spacing:.06em;text-transform:uppercase;padding:6px 12px;border-radius:999px;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.18);backdrop-filter:blur(6px);animation:up .6s .1s var(--ease) both}
    .lg-chip i{font-size:14px;color:#93c5fd}
    .lg-copy h1{font-size:40px;line-height:1.15;font-weight:800;letter-spacing:-.03em;margin:18px 0 14px;animation:up .6s .18s var(--ease) both}
    .lg-copy h1 span{background:linear-gradient(90deg,#93c5fd,#67e8f9);-webkit-background-clip:text;background-clip:text;color:transparent}
    .lg-copy p{font-size:15.5px;line-height:1.65;color:rgba(255,255,255,.75);margin:0 0 28px;animation:up .6s .26s var(--ease) both}
    .lg-feats{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
    .lg-feat{display:flex;align-items:center;gap:12px;padding:14px;border-radius:14px;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.12);backdrop-filter:blur(8px);animation:up .6s var(--ease) both;transition:transform .3s var(--ease),background .3s}
    .lg-feat:hover{transform:translateY(-3px);background:rgba(255,255,255,.12)}
    .lg-feat:nth-child(1){animation-delay:.34s}.lg-feat:nth-child(2){animation-delay:.4s}.lg-feat:nth-child(3){animation-delay:.46s}.lg-feat:nth-child(4){animation-delay:.52s}
    .lg-feat i{width:38px;height:38px;flex-shrink:0;border-radius:11px;display:inline-flex;align-items:center;justify-content:center;font-size:20px;background:rgba(255,255,255,.12);color:#bfdbfe}
    .lg-feat b{display:block;font-size:14px;font-weight:600}
    .lg-feat small{display:block;font-size:12px;color:rgba(255,255,255,.6);margin-top:2px}
    .lg-foot{font-size:12.5px;color:rgba(255,255,255,.55);animation:up .6s .6s var(--ease) both}

    /* ---------- right: form ---------- */
    .lg-main{display:flex;flex-direction:column;align-items:center;justify-content:center;padding:40px 24px;background:radial-gradient(circle at 100% 0,#eff6ff 0,transparent 45%),#fff}
    .lg-box{width:100%;max-width:400px;animation:up .6s .1s var(--ease) both}
    .lg-logos{display:flex;align-items:center;gap:14px;margin-bottom:30px}
    .lg-logos .fk{height:44px}
    .lg-logos .sep{width:1px;height:32px;background:var(--line)}
    .lg-logos .bnt{height:40px}
    .lg-box h2{font-size:28px;font-weight:700;letter-spacing:-.02em;margin:0 0 6px}
    .lg-box .sub{color:var(--muted);font-size:14.5px;margin:0 0 28px}

    .lg-alert{display:flex;gap:10px;align-items:flex-start;padding:12px 14px;border-radius:12px;font-size:13.5px;margin-bottom:18px;animation:shake .4s ease both}
    .lg-alert i{font-size:18px;flex-shrink:0;margin-top:1px}
    .lg-alert ul{margin:0;padding:0;list-style:none}
    .lg-alert.err{background:#fff1f2;color:#9f1239;border:1px solid #fecdd3}
    .lg-alert.ok{background:#f0fdf4;color:#166534;border:1px solid #bbf7d0;animation:none}
    @keyframes shake{0%,100%{transform:none}25%{transform:translateX(-5px)}75%{transform:translateX(5px)}}

    .lg-field{margin-bottom:18px}
    .lg-field label{display:block;font-size:13px;font-weight:600;color:#334155;margin-bottom:7px}
    .lg-input{position:relative}
    .lg-input>i{position:absolute;left:14px;top:50%;transform:translateY(-50%);font-size:19px;color:#94a3b8;pointer-events:none;transition:color .2s}
    .lg-input input{width:100%;height:50px;border:1.5px solid var(--line);border-radius:12px;padding:0 46px 0 44px;font:inherit;font-size:15px;color:var(--ink);background:var(--soft);outline:none;transition:border-color .2s,box-shadow .2s,background .2s}
    .lg-input input::placeholder{color:#a0aec0}
    .lg-input input:hover{border-color:#cbd5e1}
    .lg-input input:focus{border-color:var(--brand);background:#fff;box-shadow:0 0 0 4px rgba(37,99,235,.12)}
    .lg-input:focus-within>i{color:var(--brand)}
    .lg-input input:-webkit-autofill{-webkit-box-shadow:0 0 0 40px #fff inset;-webkit-text-fill-color:var(--ink)}
    .lg-eye{position:absolute;right:8px;top:50%;transform:translateY(-50%);width:34px;height:34px;border:0;background:transparent;border-radius:8px;color:#94a3b8;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;font-size:19px}
    .lg-eye:hover{background:#eef2f7;color:var(--ink)}
    .lg-caps{display:none;font-size:12px;color:#b45309;margin-top:6px}
    .lg-caps.on{display:block}

    .lg-row{display:flex;align-items:center;justify-content:space-between;margin:4px 0 24px;font-size:13.5px}
    .lg-check{display:inline-flex;align-items:center;gap:8px;cursor:pointer;color:#334155;user-select:none}
    .lg-check input{width:17px;height:17px;accent-color:var(--brand);margin:0;cursor:pointer}

    .lg-btn{position:relative;width:100%;height:50px;border:0;border-radius:12px;font:inherit;font-size:15.5px;font-weight:600;color:#fff;cursor:pointer;overflow:hidden;display:inline-flex;align-items:center;justify-content:center;gap:8px;
      background:linear-gradient(135deg,var(--brand),var(--brand2));box-shadow:0 10px 24px -10px rgba(37,99,235,.7);transition:transform .2s var(--ease),box-shadow .2s}
    .lg-btn:hover{transform:translateY(-1px);box-shadow:0 14px 28px -10px rgba(37,99,235,.8)}
    .lg-btn:active{transform:none}
    .lg-btn i{font-size:18px;transition:transform .25s var(--ease)}
    .lg-btn:hover i{transform:translateX(3px)}
    .lg-btn::after{content:"";position:absolute;inset:0;background:linear-gradient(110deg,transparent 30%,rgba(255,255,255,.25) 50%,transparent 70%);transform:translateX(-100%);transition:transform .7s}
    .lg-btn:hover::after{transform:translateX(100%)}
    .lg-btn .spin{display:none;width:18px;height:18px;border:2px solid rgba(255,255,255,.4);border-top-color:#fff;border-radius:50%;animation:rot .7s linear infinite}
    .lg-btn.busy{pointer-events:none;opacity:.9}
    .lg-btn.busy .spin{display:inline-block}
    .lg-btn.busy .txt,.lg-btn.busy i{display:none}
    @keyframes rot{to{transform:rotate(360deg)}}

    .lg-secure{display:flex;align-items:center;justify-content:center;gap:6px;margin-top:22px;font-size:12.5px;color:var(--muted)}
    .lg-secure i{font-size:15px;color:#16a34a}
    .lg-copyright{margin-top:36px;font-size:12px;color:#94a3b8;text-align:center}

    @keyframes up{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:none}}
    @media (max-width: 991px){
      .lg{grid-template-columns:minmax(0,1fr)}
      .lg-art{display:none}
      .lg-main{min-height:100vh}
    }
    @media (prefers-reduced-motion: reduce){*{animation:none!important;transition:none!important}}
  </style>
</head>
<body>
  <div class="lg">
    <aside class="lg-art">
      <div class="lg-grid"></div>
      <div><span class="lg-brand"><img src="{{ url('/').'/'.asset('assets/img/bnt_logo.png') }}" alt="Blueneba Technologies"></span></div>

      <div class="lg-copy">
        <span class="lg-chip"><i class="ti ti-sparkles"></i> Blueneba CRM</span>
        <h1>Every lead, customer &amp; complaint, <span>in one place.</span></h1>
        <p>Track leads from first call to closure, keep your customers and service team in sync, and run every process step by step.</p>
        <div class="lg-feats">
          <div class="lg-feat"><i class="ti ti-target-arrow"></i><div><b>Lead Management</b><small>Contacts, tasks &amp; opportunities</small></div></div>
          <div class="lg-feat"><i class="ti ti-users-group"></i><div><b>Customers</b><small>Profiles, KYC &amp; history</small></div></div>
          <div class="lg-feat"><i class="ti ti-message-report"></i><div><b>Complaints</b><small>Assign, track &amp; resolve</small></div></div>
          <div class="lg-feat"><i class="ti ti-route"></i><div><b>Process</b><small>Step-wise workflows</small></div></div>
        </div>
      </div>

      <div class="lg-foot">Powered by FieldKonnect Sales Engine</div>
    </aside>

    <main class="lg-main">
      <div class="lg-box">
        <div class="lg-logos">
          <img class="fk" src="{{ url('/').'/'.asset('assets/img/brand_logo.png') }}" alt="FieldKonnect">
        </div>

        <h2>Welcome back 👋</h2>
        <p class="sub">Please log in to your account to continue.</p>

        @if(session()->has('error'))
          <div class="lg-alert err"><i class="ti ti-alert-circle"></i><span>{{ session()->get('error') }}</span></div>
        @endif
        @if (session('status'))
          <div class="lg-alert ok"><i class="ti ti-circle-check"></i><span>{{ session('status') }}</span></div>
        @endif
        @if($errors->any())
          <div class="lg-alert err"><i class="ti ti-alert-circle"></i>
            <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
          </div>
        @endif

        <form method="POST" action="{{ route('login') }}" id="lgForm" novalidate>
          @csrf
          <div class="lg-field">
            <label for="email">Email or mobile</label>
            <div class="lg-input">
              <i class="ti ti-mail"></i>
              <input type="text" id="email" name="email" value="{{ old('email') }}" placeholder="you@company.com" autocomplete="username" required autofocus>
            </div>
          </div>
          <div class="lg-field">
            <label for="password">Password</label>
            <div class="lg-input">
              <i class="ti ti-lock"></i>
              <input type="password" id="password" name="password" placeholder="Enter your password" autocomplete="current-password" required>
              <button type="button" class="lg-eye" id="lgEye" title="Show password" aria-label="Show password"><i class="ti ti-eye"></i></button>
            </div>
            <div class="lg-caps" id="lgCaps"><i class="ti ti-alert-triangle"></i> Caps Lock is on</div>
          </div>

          <div class="lg-row">
            <label class="lg-check"><input type="checkbox" name="remember" value="1"> Remember me</label>
          </div>

          <button type="submit" class="lg-btn" id="lgBtn"><span class="txt">Log in</span><i class="ti ti-arrow-right"></i><span class="spin"></span></button>
        </form>

        <div class="lg-secure"><i class="ti ti-shield-check"></i> Secure login · Your data is encrypted</div>
        <div class="lg-copyright">&copy; {{ date('Y') }} Field Konnect. All rights reserved</div>
      </div>
    </main>
  </div>

  <script>
    (function () {
      var pwd = document.getElementById('password');
      var eye = document.getElementById('lgEye');
      var email = document.getElementById('email');
      eye.addEventListener('click', function () {
        var show = pwd.type === 'password';
        pwd.type = show ? 'text' : 'password';
        eye.innerHTML = show ? '<i class="ti ti-eye-off"></i>' : '<i class="ti ti-eye"></i>';
        eye.title = show ? 'Hide password' : 'Show password';
        pwd.focus();
      });
      // icon follows what is typed: email vs mobile
      email.addEventListener('input', function () {
        var ico = email.parentNode.querySelector('i');
        ico.className = /^[\d\s+()-]+$/.test(email.value) && email.value ? 'ti ti-phone' : 'ti ti-mail';
      });
      var caps = document.getElementById('lgCaps');
      ['keyup', 'keydown'].forEach(function (ev) {
        pwd.addEventListener(ev, function (e) {
          if (e.getModifierState) caps.classList.toggle('on', e.getModifierState('CapsLock'));
        });
      });
      document.getElementById('lgForm').addEventListener('submit', function (e) {
        if (!email.value.trim() || !pwd.value) {
          e.preventDefault();
          (email.value.trim() ? pwd : email).focus();
          return;
        }
        document.getElementById('lgBtn').classList.add('busy');
      });
    })();
  </script>
</body>
</html>
