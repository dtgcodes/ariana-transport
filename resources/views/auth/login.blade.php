<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign In — Ariana Towing & Transport</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Inter',system-ui,sans-serif;min-height:100vh;display:flex;background:#0a0f1e;overflow:hidden}

/* ── Left panel ── */
.left-panel{
    flex:1;display:flex;flex-direction:column;justify-content:center;align-items:center;
    padding:60px 40px;position:relative;overflow:hidden;
    background:linear-gradient(135deg,#0f172a 0%,#0a1628 40%,#071020 100%);
}

/* animated background circles */
.bg-circle{position:absolute;border-radius:50%;opacity:.06;animation:pulse 6s ease-in-out infinite}
.bg-circle-1{width:600px;height:600px;background:radial-gradient(circle,#3b82f6,transparent);top:-200px;left:-200px;animation-delay:0s}
.bg-circle-2{width:500px;height:500px;background:radial-gradient(circle,#1d4ed8,transparent);bottom:-150px;right:-100px;animation-delay:2s}
.bg-circle-3{width:300px;height:300px;background:radial-gradient(circle,#60a5fa,transparent);top:50%;left:50%;transform:translate(-50%,-50%);animation-delay:4s}
@keyframes pulse{0%,100%{transform:scale(1);opacity:.06}50%{transform:scale(1.1);opacity:.1}}

/* animated road/truck illustration */
.road-scene{position:absolute;bottom:0;left:0;right:0;height:120px;overflow:hidden}
.road{width:100%;height:60px;background:linear-gradient(180deg,#1e293b 0%,#0f172a 100%);position:absolute;bottom:0}
.road-line{position:absolute;bottom:28px;height:4px;width:80px;background:#f59e0b;border-radius:2px;animation:roadLine 2s linear infinite}
.road-line:nth-child(2){left:15%;animation-delay:.66s}
.road-line:nth-child(3){left:45%;animation-delay:1.33s}
.road-line:nth-child(4){left:75%;animation-delay:0s}
@keyframes roadLine{from{opacity:1}to{opacity:.3}}

.truck-icon{position:absolute;bottom:60px;left:-120px;font-size:48px;animation:truckDrive 8s linear infinite;color:#3b82f6;filter:drop-shadow(0 0 20px rgba(59,130,246,.6))}
@keyframes truckDrive{from{left:-120px}to{left:calc(100% + 120px)}}

/* logo & branding */
.brand{position:relative;z-index:10;text-align:center;max-width:460px}
.brand-logo{width:180px;height:180px;object-fit:contain;margin-bottom:28px;filter:drop-shadow(0 0 40px rgba(59,130,246,.4));animation:logoFloat 4s ease-in-out infinite}
@keyframes logoFloat{0%,100%{transform:translateY(0)}50%{transform:translateY(-10px)}}
.brand-tagline{font-size:13px;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:#3b82f6;margin-bottom:12px}
.brand-title{font-size:34px;font-weight:800;color:#fff;line-height:1.2;margin-bottom:16px;letter-spacing:-0.5px}
.brand-title span{background:linear-gradient(135deg,#60a5fa,#3b82f6);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
.brand-desc{font-size:15px;color:#64748b;line-height:1.7;margin-bottom:40px}

/* stats row */
.stats-row{display:flex;gap:32px;justify-content:center}
.stat{text-align:center}
.stat-num{font-size:24px;font-weight:800;color:#3b82f6}
.stat-lbl{font-size:11px;color:#475569;text-transform:uppercase;letter-spacing:.5px;margin-top:2px}

/* divider */
.divider-line{width:1px;background:linear-gradient(180deg,transparent,#1e293b,transparent);position:absolute;right:0;top:0;bottom:0}

/* ── Right panel (form) ── */
.right-panel{
    width:480px;display:flex;flex-direction:column;justify-content:center;align-items:center;
    padding:60px 48px;background:#fff;position:relative;
}
.right-panel::before{
    content:'';position:absolute;inset:0;
    background:linear-gradient(180deg,#f8faff 0%,#fff 30%,#fff 70%,#f0f7ff 100%);
}
.form-inner{position:relative;z-index:1;width:100%}

.form-header{margin-bottom:40px}
.form-eyebrow{font-size:12px;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:#3b82f6;margin-bottom:10px;display:flex;align-items:center;gap:8px}
.form-eyebrow::before{content:'';width:24px;height:2px;background:#3b82f6;display:inline-block}
.form-title{font-size:30px;font-weight:800;color:#0f172a;letter-spacing:-0.5px;margin-bottom:8px}
.form-subtitle{font-size:14px;color:#64748b}

/* session status */
.session-status{background:#dbeafe;border:1px solid #bfdbfe;border-radius:10px;padding:12px 16px;font-size:13px;color:#1d4ed8;margin-bottom:24px;display:flex;align-items:center;gap:8px}

/* error messages */
.error-msg{font-size:12px;color:#dc2626;margin-top:5px;display:flex;align-items:center;gap:4px}

/* input groups */
.field{margin-bottom:22px}
.field-label{display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:8px}
.input-wrap{position:relative}
.input-icon{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:14px;pointer-events:none;transition:color .2s}
.field-input{
    width:100%;padding:13px 14px 13px 42px;
    border:1.5px solid #e2e8f0;border-radius:12px;
    font-size:14px;font-family:'Inter',sans-serif;color:#0f172a;background:#f8fafc;
    outline:none;transition:all .2s;
}
.field-input:focus{border-color:#3b82f6;background:#fff;box-shadow:0 0 0 4px rgba(59,130,246,.1)}
.field-input:focus + .input-icon, .input-wrap:focus-within .input-icon{color:#3b82f6}
.pass-toggle{position:absolute;right:14px;top:50%;transform:translateY(-50%);color:#94a3b8;cursor:pointer;font-size:14px;background:none;border:none;transition:color .2s}
.pass-toggle:hover{color:#3b82f6}

/* remember + forgot */
.form-meta{display:flex;justify-content:space-between;align-items:center;margin-bottom:28px}
.remember{display:flex;align-items:center;gap:8px;cursor:pointer}
.remember input{width:16px;height:16px;accent-color:#3b82f6;cursor:pointer}
.remember span{font-size:13px;color:#64748b}
.forgot-link{font-size:13px;color:#3b82f6;text-decoration:none;font-weight:500;transition:color .2s}
.forgot-link:hover{color:#1d4ed8}

/* submit button */
.btn-login{
    width:100%;padding:14px;background:linear-gradient(135deg,#1d4ed8,#3b82f6);
    color:#fff;font-size:15px;font-weight:700;font-family:'Inter',sans-serif;
    border:none;border-radius:12px;cursor:pointer;
    display:flex;align-items:center;justify-content:center;gap:10px;
    transition:all .2s;box-shadow:0 4px 20px rgba(59,130,246,.4);
    letter-spacing:.3px;
}
.btn-login:hover{transform:translateY(-1px);box-shadow:0 8px 28px rgba(59,130,246,.5)}
.btn-login:active{transform:translateY(0)}
.btn-login i{font-size:13px}

/* footer note */
.form-footer{margin-top:32px;text-align:center}
.form-footer p{font-size:12px;color:#94a3b8;line-height:1.6}
.form-footer strong{color:#475569}

/* badge strip */
.badge-strip{display:flex;justify-content:center;gap:16px;margin-top:20px}
.badge{display:flex;align-items:center;gap:5px;font-size:11px;color:#94a3b8;font-weight:500}
.badge i{font-size:12px;color:#64748b}

@media(max-width:900px){
    .left-panel{display:none}
    .right-panel{width:100%;padding:40px 32px}
}
</style>
</head>
<body>

<!-- LEFT — branding panel -->
<div class="left-panel">
    <div class="bg-circle bg-circle-1"></div>
    <div class="bg-circle bg-circle-2"></div>
    <div class="bg-circle bg-circle-3"></div>

    <div class="brand">
        <img src="/logoarianatransport.jpg" alt="Ariana Transport Logo" class="brand-logo">
        <div class="brand-tagline">Operations Management System</div>
        <h1 class="brand-title">Ariana Towing<br>&amp; <span>Transport, INC</span></h1>
        <p class="brand-desc">Enterprise platform for managing container logistics,<br>vehicle transport, fleet compliance, and billing — all in one place.</p>
        <div class="stats-row">
            <div class="stat"><div class="stat-num">4</div><div class="stat-lbl">Job Types</div></div>
            <div class="stat"><div class="stat-num">US</div><div class="stat-lbl">Operations</div></div>
            <div class="stat"><div class="stat-num">DOT</div><div class="stat-lbl">Compliant</div></div>
        </div>
    </div>

    <div class="road-scene">
        <div class="road"></div>
        <div class="road-line"></div>
        <div class="road-line"></div>
        <div class="road-line"></div>
        <div class="road-line"></div>
        <div class="truck-icon"><i class="fas fa-truck"></i></div>
    </div>

    <div class="divider-line"></div>
</div>

<!-- RIGHT — login form -->
<div class="right-panel">
    <div class="form-inner">

        <div class="form-header">
            <div class="form-eyebrow">Secure Access</div>
            <h2 class="form-title">Welcome back</h2>
            <p class="form-subtitle">Sign in to your ERP account to continue</p>
        </div>

        @if(session('status'))
            <div class="session-status"><i class="fas fa-check-circle"></i> {{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="field">
                <label class="field-label" for="email">Email Address</label>
                <div class="input-wrap">
                    <i class="fas fa-envelope input-icon"></i>
                    <input id="email" type="email" name="email" class="field-input"
                           value="{{ old('email') }}" placeholder="you@company.com"
                           required autofocus autocomplete="username">
                </div>
                @error('email')<div class="error-msg"><i class="fas fa-exclamation-circle"></i>{{ $message }}</div>@enderror
            </div>

            <div class="field">
                <label class="field-label" for="password">Password</label>
                <div class="input-wrap">
                    <i class="fas fa-lock input-icon"></i>
                    <input id="password" type="password" name="password" class="field-input"
                           placeholder="••••••••" required autocomplete="current-password">
                    <button type="button" class="pass-toggle" onclick="togglePass()" id="passToggleBtn">
                        <i class="fas fa-eye" id="passIcon"></i>
                    </button>
                </div>
                @error('password')<div class="error-msg"><i class="fas fa-exclamation-circle"></i>{{ $message }}</div>@enderror
            </div>

            <div class="form-meta">
                <label class="remember">
                    <input type="checkbox" name="remember" id="remember_me">
                    <span>Keep me signed in</span>
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="forgot-link">Forgot password?</a>
                @endif
            </div>

            <button type="submit" class="btn-login">
                <i class="fas fa-arrow-right-to-bracket"></i> Sign In to ERP
            </button>
        </form>

        <div class="form-footer">
            <p>Access restricted to authorized personnel only.<br><strong>Ariana Towing &amp; Transport, INC</strong> — USA</p>
            <div class="badge-strip">
                <div class="badge"><i class="fas fa-shield-halved"></i> SSL Secured</div>
                <div class="badge"><i class="fas fa-lock"></i> Encrypted</div>
                <div class="badge"><i class="fas fa-user-shield"></i> Role-Based Access</div>
            </div>
        </div>

    </div>
</div>

<script>
function togglePass(){
    const inp = document.getElementById('password');
    const ico = document.getElementById('passIcon');
    if(inp.type === 'password'){
        inp.type = 'text';
        ico.className = 'fas fa-eye-slash';
    } else {
        inp.type = 'password';
        ico.className = 'fas fa-eye';
    }
}
</script>
</body>
</html>
