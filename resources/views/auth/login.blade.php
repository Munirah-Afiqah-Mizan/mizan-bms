<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Login — Mizan BMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"/>
    <style>
        :root {
            --navy: #1B2B4B;
            --navy-light: #32476f;
            --gold: #C4922A;
            --gold-light: #ffd15c;
            --gold-dark: #7B5217;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f0f2f5;
            font-family: 'Segoe UI', sans-serif;
            overflow: hidden;
        }

        .login-wrapper {
            width: 900px;
            height: 560px;
            border-radius: 20px;
            box-shadow: 0 24px 60px rgba(0,0,0,0.18);
            position: relative;
            overflow: hidden;
            display: flex;
        }

        /* ── Colour panel ── */
        .colour-panel {
            position: absolute;
            top: 0; bottom: 0;
            width: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 48px 40px;
            transition: transform 0.65s cubic-bezier(0.77,0,0.175,1),
                        background-color 0.65s ease;
            z-index: 10;
            /* Default: navy panel on RIGHT */
            left: 50%;
            background-color: var(--navy);
        }

        /* Admin mode = navy panel slides to LEFT */
        .login-wrapper.admin-mode .colour-panel {
            transform: translateX(-100%);
            background-color: var(--gold);
        }

        .colour-panel .brand-icon {
            width: 50px; height: 50px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; font-weight: 700; color: white;
            margin-bottom: 20px;
            background: rgba(255,255,255,0.15);
            border: 2px solid rgba(255,255,255,0.3);
        }

        .colour-panel h2 {
            font-size: 22px; font-weight: 700;
            color: white; text-align: center;
            line-height: 1.35; margin-bottom: 12px;
        }

        .colour-panel h2 span {
            color: var(--gold-light);
            text-decoration: underline;
            text-decoration-color: rgba(196,146,42,0.4);
            text-underline-offset: 4px;
        }

        .colour-panel p {
            font-size: 13px;
            color: rgba(255,255,255,0.75);
            text-align: center; line-height: 1.7;
        }

        /* ── Form panels ── */
        .forms-container {
            display: flex;
            width: 100%;
        }

        .form-panel {
            width: 50%;
            flex-shrink: 0;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 44px;
        }

        .form-inner { width: 100%; }

        .form-inner h4 {
            font-size: 22px; font-weight: 700;
            color: var(--navy); margin-bottom: 4px;
        }

        .form-inner .subtitle {
            font-size: 13px; color: #6B7A99; margin-bottom: 24px;
        }

        .role-indicator {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 5px 12px; border-radius: 20px;
            font-size: 11px; font-weight: 600;
            text-transform: uppercase; letter-spacing: 0.06em;
            margin-bottom: 16px;
        }

        .role-indicator.client {
            background: #FEF3E2;
            color: var(--gold-dark);
            border: 1px solid #F0C96A;
        }

        .role-indicator.admin {
            background: #EEF2FF;
            color: var(--navy);
            border: 1px solid #C5D0E8;
        }

        .form-label {
            font-size: 11px; font-weight: 600;
            color: #6B7A99; text-transform: uppercase;
            letter-spacing: 0.06em; margin-bottom: 6px;
            display: block;
        }

        .form-control {
            border: 1.5px solid #ddd8cf; border-radius: 8px;
            font-size: 14px; padding: 10px 14px; width: 100%;
        }

        .form-control:focus { outline: none; box-shadow: none; }
        .client-form .form-control:focus { border-color: var(--gold); }
        .admin-form .form-control:focus { border-color: var(--navy); }

        .btn-submit {
            width: 100%; padding: 11px;
            font-size: 14px; font-weight: 600;
            border: none; border-radius: 8px; color: white;
            cursor: pointer; transition: opacity 0.2s;
            margin-top: 18px;
        }

        .btn-submit.client-btn { background: var(--gold); }
        .btn-submit.client-btn:hover { background: var(--gold-dark); }
        .btn-submit.admin-btn { background: var(--navy); }
        .btn-submit.admin-btn:hover { background: var(--navy-light); }

        /* ── Toggle button ── */
        .toggle-btn {
            margin-top: 28px;
            padding: 10px 28px;
            border-radius: 25px;
            font-size: 13px; font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            border: 2px solid rgba(255,255,255,0.7);
            background: transparent;
            color: white;
        }

        .toggle-btn:hover {
            background: rgba(255,255,255,0.15);
            border-color: white;
        }

        /* ── Error alert ── */
        .error-alert {
            background: #FDECEA; color: #C0392B;
            border-radius: 8px; padding: 10px 14px;
            font-size: 13px; margin-bottom: 14px;
            display: flex; align-items: center; gap: 8px;
        }

        /* ── Password eye ── */
        .pw-wrap { position: relative; }
        .pw-wrap .form-control { padding-right: 42px; }
        .pw-eye {
            position: absolute; right: 13px; top: 50%;
            transform: translateY(-50%);
            cursor: pointer; color: #6B7A99; font-size: 16px;
        }
        .pw-eye:hover { color: var(--navy); }
    </style>
</head>
<body>

<div class="login-wrapper" id="loginWrapper">

    <div class="forms-container">

        {{-- ── Client form (LEFT) ── --}}
        <div class="form-panel">
            <div class="form-inner client-form">
                <div class="role-indicator client">
                    <i class="bi bi-person-fill"></i> Client Portal
                </div>
                <h4>Client Access</h4>
                <p class="subtitle">Sign in to access your account</p>

                @if($errors->any() && old('role') === 'client')
                    <div class="error-alert">
                        <i class="bi bi-exclamation-circle"></i>
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}">
                    @csrf
                    <input type="hidden" name="role" value="client"/>
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control"
                               value="{{ old('role') === 'client' ? old('email') : '' }}"
                               placeholder="your@email.com" required/>
                    </div>
                    <div class="mb-1">
                        <label class="form-label">Password</label>
                        <div class="pw-wrap">
                            <input type="password" name="password" id="clientPassword"
                                   class="form-control" placeholder="••••••••" required/>
                            <span class="pw-eye" onclick="togglePassword('clientPassword','clientEye')">
                                <i class="bi bi-eye" id="clientEye"></i>
                            </span>
                        </div>
                    </div>
                    <button type="submit" class="btn-submit client-btn">Sign In</button>
                </form>
            </div>
        </div>

        {{-- ── Admin form (RIGHT) ── --}}
        <div class="form-panel">
            <div class="form-inner admin-form">
                <div class="role-indicator admin">
                    <i class="bi bi-shield-lock-fill"></i> Admin Portal
                </div>
                <h4>Admin Access</h4>
                <p class="subtitle">Sign in to access Admin account</p>

                @if($errors->any() && old('role') === 'admin')
                    <div class="error-alert">
                        <i class="bi bi-exclamation-circle"></i>
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}">
                    @csrf
                    <input type="hidden" name="role" value="admin"/>
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control"
                               value="{{ old('role') === 'admin' ? old('email') : '' }}"
                               placeholder="admin@mizan.com" required/>
                    </div>
                    <div class="mb-1">
                        <label class="form-label">Password</label>
                        <div class="pw-wrap">
                            <input type="password" name="password" id="adminPassword"
                                   class="form-control" placeholder="••••••••" required/>
                            <span class="pw-eye" onclick="togglePassword('adminPassword','adminEye')">
                                <i class="bi bi-eye" id="adminEye"></i>
                            </span>
                        </div>
                    </div>
                    <button type="submit" class="btn-submit admin-btn">Sign In as Admin</button>
                </form>
            </div>
        </div>

    </div>

    {{-- ── Sliding navy panel ── --}}
    <div class="colour-panel" id="colourPanel">
        <div class="brand-icon">M</div>

        {{-- Client text (shown when panel is on right = default) --}}
        <div id="clientText" style="text-align:center;">
            <h2>Mizan Business Solution & Services Sdn. Bhd.<br/><span>Business Management System</span></h2>
            <p style="margin-top:10px;">Admin can<br/>Register clients, review documents,<br/>track deadlines and generate invoices.</p>
        </div>

        {{-- Admin text (shown when panel slides to left) --}}
        <div id="adminText" style="display:none; text-align:center;">
            <h2>Mizan Business Solution & Services Sdn. Bhd.<br/><span>Business Management System</span></h2>
            <p style="margin-top:10px;">You can<br/>Track services, upload documents,<br/>and monitor deadlines in one place.</p>
        </div>

        <button class="toggle-btn" id="toggleBtn" onclick="toggleMode()">
            Sign in as Admin
        </button>
    </div>

</div>

<script>
    let isAdmin = false;

    function toggleMode() {
        isAdmin = !isAdmin;
        applyMode(true);
    }

    function applyMode(animate) {
        const wrapper   = document.getElementById('loginWrapper');
        const panel     = document.getElementById('colourPanel');
        const btn       = document.getElementById('toggleBtn');
        const clientTxt = document.getElementById('clientText');
        const adminTxt  = document.getElementById('adminText');

        if (!animate) {
            panel.style.transition = 'none';
            setTimeout(() => { panel.style.transition = ''; }, 50);
        }

        if (isAdmin) {
            // Panel slides to left, admin form visible on right
            wrapper.classList.add('admin-mode');
            btn.textContent = 'Sign in as Client';
            clientTxt.style.display = 'none';
            adminTxt.style.display  = 'block';
        } else {
            // Panel stays on right, client form visible on left
            wrapper.classList.remove('admin-mode');
            btn.textContent = 'Sign in as Admin';
            clientTxt.style.display = 'block';
            adminTxt.style.display  = 'none';
        }
    }

    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon  = document.getElementById(iconId);
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }

    // Restore correct panel side after validation error
    @if(old('role') === 'admin')
        isAdmin = true;
    @endif
    applyMode(false);
</script>
</body>
</html>