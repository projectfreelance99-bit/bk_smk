<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="#070a1c">
<title>Login - SIBK SMK Nurul Qarnain</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="{{ asset('assets/vendor/sweetalert2/sweetalert2.min.css') }}">
<style>
*{margin:0;padding:0;box-sizing:border-box}

:root{
  --primary:#0d5c63;
  --primary-2:#14a0ab;
  --accent:#ffb703;
  --accent-2:#fb8500;
  --pink:#ff006e;
  --purple:#8338ec;
  --blue:#3a86ff;
  --green:#06d6a0;
  --dark:#070a1c;
  --dark-2:#0a0e27;
  --dark-3:#131836;
  --dark-4:#1c2247;
  --gray:#6b7280;
  --text:#e8ecf5;
  --text-dim:#a0a8bd;
  --text-dim-2:#7a8399;
  --line:rgba(255,255,255,.08);
  --line-2:rgba(255,255,255,.12);
  --glass:rgba(255,255,255,.04);
  --glass-2:rgba(255,255,255,.06);
  --grad-primary:linear-gradient(135deg,#0d5c63 0%,#14a0ab 100%);
  --grad-accent:linear-gradient(135deg,#ffb703 0%,#fb8500 100%);
  --grad-mesh:radial-gradient(at 20% 20%,#14a0ab 0%,transparent 50%),radial-gradient(at 80% 20%,#8338ec 0%,transparent 50%),radial-gradient(at 80% 80%,#ff006e 0%,transparent 50%),radial-gradient(at 20% 80%,#ffb703 0%,transparent 50%);
}

html,body{height:100%}
body{
  font-family:'Inter',-apple-system,BlinkMacSystemFont,sans-serif;
  color:var(--text);
  background:var(--dark-2);
  line-height:1.6;
  -webkit-font-smoothing:antialiased;
  overflow-x:hidden;
}
h1,h2,h3,h4{font-family:'Space Grotesk',sans-serif;letter-spacing:-.02em;line-height:1.15}

/* ============ BACKGROUND ============ */
.login-bg{
  position:fixed;
  inset:0;
  z-index:0;
  background:linear-gradient(135deg,#05081a 0%,#0a0e27 40%,#0d2a3a 100%);
  overflow:hidden;
}
.login-bg::before{
  content:'';
  position:absolute;inset:0;
  background:var(--grad-mesh);
  opacity:.35;
  animation:meshMove 20s ease-in-out infinite;
}
@keyframes meshMove{
  0%,100%{transform:translate(0,0) rotate(0)}
  50%{transform:translate(-40px,-30px) rotate(5deg)}
}
.login-bg-grid{
  position:absolute;inset:0;
  opacity:.1;
  background-image:
    linear-gradient(rgba(20,160,171,.6) 1px,transparent 1px),
    linear-gradient(90deg,rgba(20,160,171,.6) 1px,transparent 1px);
  background-size:80px 80px;
  mask-image:radial-gradient(ellipse at center,#000 20%,transparent 75%);
  -webkit-mask-image:radial-gradient(ellipse at center,#000 20%,transparent 75%);
}
.blob{position:absolute;border-radius:50%;filter:blur(100px);opacity:.4;pointer-events:none}
.blob.b1{width:500px;height:500px;background:#14a0ab;top:-150px;left:-150px;animation:float1 15s ease-in-out infinite}
.blob.b2{width:450px;height:450px;background:#8338ec;bottom:-150px;right:-150px;animation:float2 18s ease-in-out infinite}
.blob.b3{width:350px;height:350px;background:#ff006e;top:40%;right:20%;animation:float1 20s ease-in-out infinite}
.blob.b4{width:300px;height:300px;background:#ffb703;bottom:20%;left:15%;animation:float2 22s ease-in-out infinite}
@keyframes float1{0%,100%{transform:translate(0,0)}50%{transform:translate(60px,-40px)}}
@keyframes float2{0%,100%{transform:translate(0,0)}50%{transform:translate(-50px,50px)}}

/* ============ CONTAINER ============ */
.login-wrap{
  position:relative;
  z-index:1;
  min-height:100vh;
  display:flex;
  flex-direction:column;
  align-items:center;
  justify-content:center;
  padding:80px 24px 40px;
}

/* Top nav */
.top-nav{
  position:absolute;
  top:0;
  left:0;
  right:0;
  padding:20px 40px;
  display:flex;
  justify-content:space-between;
  align-items:center;
  z-index:10;
}
.back-home{
  display:inline-flex;
  align-items:center;
  gap:8px;
  color:var(--text-dim);
  text-decoration:none;
  font-size:.85rem;
  font-weight:600;
  padding:8px 14px;
  border-radius:10px;
  transition:all .3s;
  backdrop-filter:blur(10px);
  background:var(--glass-2);
  border:1px solid var(--line);
}
.back-home:hover{
  color:var(--accent);
  background:rgba(255,183,3,.1);
  border-color:rgba(255,183,3,.3);
  transform:translateX(-3px);
}
.back-home i{font-size:.8rem}

/* Mini brand - LOGO IMAGE */
.top-nav .mini-brand{
  display:inline-flex;
  align-items:center;
  gap:10px;
  color:var(--text);
  text-decoration:none;
  font-weight:700;
  font-size:.9rem;
}
.top-nav .mini-brand-icon{
  width:40px;height:40px;border-radius:11px;
  background:var(--grad-primary);
  display:grid;place-items:center;
  box-shadow:0 6px 16px rgba(20,160,171,.4);
  position:relative;
  overflow:hidden;
  padding:4px;
  flex-shrink:0;
}
.top-nav .mini-brand-icon img{
  width:100%;
  height:100%;
  object-fit:contain;
  position:relative;
  z-index:1;
}
.top-nav .mini-brand-icon::after{
  content:'';position:absolute;inset:0;
  background:linear-gradient(135deg,transparent 40%,rgba(255,255,255,.4) 50%,transparent 60%);
  transform:translateX(-100%);
  animation:shine 3s infinite;
  pointer-events:none;
  z-index:2;
}
@keyframes shine{100%{transform:translateX(100%)}}

/* ============ CARD ============ */
.login-card{
  width:100%;
  max-width:460px;
  background:var(--dark-3);
  border:1px solid var(--line);
  border-radius:28px;
  padding:44px 40px;
  box-shadow:0 30px 80px rgba(0,0,0,.5), 0 0 0 1px rgba(20,160,171,.06);
  position:relative;
  overflow:hidden;
  animation:cardFadeIn .8s cubic-bezier(.4,0,.2,1) both;
}
@keyframes cardFadeIn{
  from{opacity:0;transform:translateY(30px)}
  to{opacity:1;transform:translateY(0)}
}
.login-card::before{
  content:'';
  position:absolute;
  top:0;left:0;right:0;
  height:4px;
  background:var(--grad-accent);
}
.login-card::after{
  content:'';
  position:absolute;
  top:-100px;right:-100px;
  width:250px;height:250px;
  border-radius:50%;
  background:radial-gradient(circle,rgba(20,160,171,.15) 0%,transparent 70%);
  pointer-events:none;
}

/* Logo & Header - LOGO IMAGE */
.card-logo{
  display:flex;
  align-items:center;
  justify-content:center;
  gap:12px;
  margin-bottom:24px;
  position:relative;
  z-index:1;
}
.card-logo-icon{
  width:60px;height:60px;border-radius:16px;
  background:var(--grad-primary);
  display:grid;place-items:center;
  box-shadow:0 10px 28px rgba(20,160,171,.4);
  position:relative;
  overflow:hidden;
  padding:6px;
  flex-shrink:0;
}
.card-logo-icon img{
  width:100%;
  height:100%;
  object-fit:contain;
  position:relative;
  z-index:1;
}
.card-logo-icon::after{
  content:'';position:absolute;inset:0;
  background:linear-gradient(135deg,transparent 40%,rgba(255,255,255,.5) 50%,transparent 60%);
  transform:translateX(-100%);
  animation:shine 3s infinite;
  pointer-events:none;
  z-index:2;
}
.card-logo-text{
  text-align:left;
}
.card-logo-text h3{
  font-size:1.15rem;
  font-weight:700;
  color:var(--text);
  line-height:1.1;
}
.card-logo-text small{
  display:block;
  font-size:.7rem;
  color:var(--text-dim);
  font-weight:500;
  letter-spacing:.5px;
  text-transform:uppercase;
  margin-top:3px;
}

.card-header{
  text-align:center;
  margin-bottom:28px;
  position:relative;
  z-index:1;
}
.card-header h2{
  font-size:1.55rem;
  font-weight:700;
  color:var(--text);
  margin-bottom:8px;
}
.card-header p{
  color:var(--text-dim);
  font-size:.9rem;
  font-weight:400;
}

/* ============ FORM ============ */
.form-group{margin-bottom:18px}
.form-label{
  display:flex;
  align-items:center;
  justify-content:space-between;
  font-size:.83rem;
  font-weight:600;
  color:var(--text);
  margin-bottom:8px;
}
.form-label a{
  color:var(--primary-2);
  text-decoration:none;
  font-weight:600;
  font-size:.76rem;
  transition:color .3s;
}
.form-label a:hover{color:var(--accent)}

.input-wrap{
  position:relative;
  display:flex;
  align-items:center;
}
.input-icon{
  position:absolute;
  left:16px;
  color:var(--text-dim-2);
  font-size:.92rem;
  pointer-events:none;
  transition:color .3s;
  z-index:2;
}
.form-input{
  width:100%;
  padding:14px 16px 14px 46px;
  border-radius:13px;
  border:1px solid var(--line);
  background:var(--dark-2);
  color:var(--text);
  font-size:.92rem;
  font-family:inherit;
  font-weight:500;
  transition:all .3s;
  outline:none;
}
.form-input::placeholder{
  color:var(--text-dim-2);
  font-weight:400;
}
.form-input:hover{
  border-color:rgba(20,160,171,.3);
  background:var(--dark-4);
}
.form-input:focus{
  border-color:var(--primary-2);
  background:var(--dark-4);
  box-shadow:0 0 0 4px rgba(20,160,171,.15);
}
.input-wrap:focus-within .input-icon{
  color:var(--primary-2);
}

.toggle-pass{
  position:absolute;
  right:14px;
  background:none;
  border:none;
  color:var(--text-dim-2);
  font-size:.9rem;
  cursor:pointer;
  padding:6px;
  border-radius:8px;
  transition:all .3s;
  z-index:2;
}
.toggle-pass:hover{
  color:var(--primary-2);
  background:rgba(20,160,171,.1);
}

/* Checkbox */
.form-row{
  display:flex;
  align-items:center;
  justify-content:space-between;
  margin-bottom:22px;
  flex-wrap:wrap;
  gap:12px;
}
.checkbox-wrap{
  display:flex;
  align-items:center;
  gap:10px;
  cursor:pointer;
  user-select:none;
}
.checkbox-wrap input{display:none}
.checkbox-box{
  width:20px;
  height:20px;
  border-radius:6px;
  border:1px solid var(--line-2);
  background:var(--dark-2);
  display:grid;
  place-items:center;
  transition:all .3s;
  flex-shrink:0;
}
.checkbox-box i{
  font-size:.68rem;
  color:var(--dark);
  opacity:0;
  transform:scale(0);
  transition:all .3s;
}
.checkbox-wrap input:checked + .checkbox-box{
  background:var(--grad-accent);
  border-color:transparent;
  box-shadow:0 4px 12px rgba(255,183,3,.35);
}
.checkbox-wrap input:checked + .checkbox-box i{
  opacity:1;
  transform:scale(1);
}
.checkbox-label{
  font-size:.85rem;
  color:var(--text-dim);
  font-weight:500;
}

/* Submit button */
.btn-submit{
  width:100%;
  padding:15px;
  border-radius:13px;
  border:none;
  background:var(--grad-accent);
  color:var(--dark);
  font-family:inherit;
  font-weight:700;
  font-size:.95rem;
  cursor:pointer;
  transition:all .3s cubic-bezier(.4,0,.2,1);
  display:flex;
  align-items:center;
  justify-content:center;
  gap:10px;
  box-shadow:0 12px 32px rgba(255,183,3,.35);
  position:relative;
  overflow:hidden;
}
.btn-submit::before{
  content:'';
  position:absolute;
  inset:0;
  background:linear-gradient(135deg,transparent 40%,rgba(255,255,255,.4) 50%,transparent 60%);
  transform:translateX(-100%);
  transition:transform .6s;
}
.btn-submit:hover{
  transform:translateY(-3px);
  box-shadow:0 18px 42px rgba(255,183,3,.5);
}
.btn-submit:hover::before{
  transform:translateX(100%);
}
.btn-submit:active{transform:translateY(-1px)}

/* Register link */
.register-link{
  text-align:center;
  color:var(--text-dim);
  font-size:.88rem;
  font-weight:400;
  margin-top:22px;
}
.register-link a{
  color:var(--accent);
  text-decoration:none;
  font-weight:700;
  transition:color .3s;
}
.register-link a:hover{color:var(--accent-2)}

/* Error & Success */
.error-message,
.success-message{
  display:none;
  padding:12px 16px;
  border-radius:12px;
  font-size:.85rem;
  font-weight:600;
  margin-bottom:20px;
  align-items:center;
  gap:10px;
}
.error-message{
  background:rgba(255,0,110,.12);
  border:1px solid rgba(255,0,110,.3);
  color:#ff5599;
}
.success-message{
  background:rgba(6,214,160,.12);
  border:1px solid rgba(6,214,160,.3);
  color:var(--green);
}
.error-message.show,
.success-message.show{display:flex}

/* Footer */
.login-footer{
  margin-top:28px;
  text-align:center;
  color:var(--text-dim-2);
  font-size:.78rem;
  font-weight:500;
  position:relative;
  z-index:1;
}
.login-footer .heart{color:var(--pink)}

/* ============ RESPONSIVE ============ */
@media(max-width:520px){
  .login-wrap{padding:70px 16px 30px}
  .top-nav{padding:16px 20px}
  .top-nav .mini-brand span{display:none}
  .login-card{
    padding:32px 24px;
    border-radius:22px;
  }
  .card-header h2{font-size:1.35rem}
  .card-logo-icon{width:54px;height:54px;border-radius:14px;padding:5px}
  .card-logo-text h3{font-size:1.05rem}
  .form-row{flex-direction:column;align-items:flex-start;gap:12px}
}

@media(max-width:380px){
  .card-logo-text small{font-size:.62rem}
  .card-header h2{font-size:1.25rem}
  .login-card{padding:28px 18px}
}
</style>
</head>
<body>

<!-- ============ BACKGROUND ============ -->
<div class="login-bg">
  <div class="login-bg-grid"></div>
  <div class="blob b1"></div>
  <div class="blob b2"></div>
  <div class="blob b3"></div>
  <div class="blob b4"></div>
</div>

<!-- ============ TOP NAV ============ -->
<div class="top-nav">
  <a href="/" class="back-home">
    <i class="fas fa-arrow-left"></i>
    Kembali
  </a>
  <a href="{{ route('landing') }}" class="mini-brand">
    <div class="mini-brand-icon">
      <img src="{{ asset('logosmk.png') }}" alt="Logo SMK Nurul Qarnain">
    </div>
    <span>SIBK</span>
  </a>
</div>

<!-- ============ LOGIN WRAP ============ -->
<div class="login-wrap">

  <div class="login-card">

    <!-- Logo -->
    <div class="card-logo">
      <div class="card-logo-icon">
        <img src="{{ asset('logosmk.png') }}" alt="Logo SMK Nurul Qarnain">
      </div>
      <div class="card-logo-text">
        <h3>SIBK</h3>
        <small>SMK Nurul Qarnain</small>
      </div>
    </div>

    <!-- Header -->
    <div class="card-header">
      <h2>Login</h2>
      <p>Silahkan masukkan username dan password Anda</p>
    </div>

    <!-- Error -->
    <div class="error-message" id="errorMsg">
      <i class="fas fa-circle-exclamation"></i>
      <span id="errorText">Username atau password salah!</span>
    </div>

    <!-- Success -->
    <div class="success-message" id="successMsg">
      <i class="fas fa-circle-check"></i>
      <span id="successText">Login berhasil! Mengalihkan...</span>
    </div>


    <form id="loginForm" action="{{ route('login.proses') }}" method="POST">
      @csrf

      <div class="form-group">
        <label class="form-label" for="username">Username</label>
        <div class="input-wrap">
          <i class="fas fa-user input-icon"></i>
          <input
            type="text"
            id="username"
            name="username"
            class="form-input"
            placeholder="Masukkan username"
            value="{{ old('username') }}"
            autocomplete="username"
            required
            autofocus
          >
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="password">Password</label>
        <div class="input-wrap">
          <i class="fas fa-lock input-icon"></i>
          <input
            type="password"
            id="password"
            name="password"
            class="form-input"
            placeholder="Masukkan password"
            autocomplete="current-password"
            required
          >
          <button type="button" class="toggle-pass" id="togglePass" aria-label="Tampilkan password">
            <i class="fas fa-eye"></i>
          </button>
        </div>
      </div>

      @if ($errors->any())
        <div class="error-message show" role="alert" style="display:flex">
          <i class="fas fa-circle-exclamation"></i>
          <span>{{ $errors->first() }}</span>
        </div>
      @endif

      @if (session('success'))
        <div class="success-message show" role="status" style="display:flex">
          <i class="fas fa-circle-check"></i>
          <span>{{ session('success') }}</span>
        </div>
      @endif

      <button type="submit" class="btn-submit" id="submitBtn">
        <span>Login</span>
        <i class="fas fa-arrow-right"></i>
      </button>
    </form>

    <p class="register-link">
      Belum punya akun? <a href="#">Daftar Sekarang</a>
    </p>

    <div class="login-footer">
      © 2026 SMK Nurul Qarnain · SIBK
    </div>

  </div>

</div>

<script>
const togglePass = document.getElementById('togglePass');
const passwordInput = document.getElementById('password');

if (togglePass && passwordInput) {
  togglePass.addEventListener('click', () => {
    const isPassword = passwordInput.type === 'password';
    passwordInput.type = isPassword ? 'text' : 'password';

    const icon = togglePass.querySelector('i');
    if (icon) {
      icon.className = isPassword ? 'fas fa-eye-slash' : 'fas fa-eye';
    }
  });
}
</script>
@include('layouts.sweetalert2', ['sweetAlertValidation' => true])
</body>
</html>
