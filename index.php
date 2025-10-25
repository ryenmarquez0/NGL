<?php
session_start();

if (!isset($_SESSION['csrf_token'])) {
   
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}


if (isset($_SESSION['username'])) {
    header("Location: wall.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Confusion Wall — Login / Register</title>
  <meta name="description" content="Confess (or confuse) anonymously — Confusion Wall" />
  <style>
    
    :root{
      --bg:#0f1724;
      --glass-bg: rgba(255,255,255,0.06);
      --glass-border: rgba(255,255,255,0.08);
      --accent: rgba(255,255,255,0.95);
      --soft-shadow: 0 8px 30px rgba(2,6,23,0.6);
      --blur: 10px;
      --glass-blur: 6px;
      font-family: Inter, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
    }
    html,body{height:100%;margin:0;}
    body{
      min-height:100%;
      background:
        radial-gradient(1200px 600px at 10% 10%, rgba(99,102,241,0.12), transparent),
        radial-gradient(900px 400px at 90% 90%, rgba(56,189,248,0.06), transparent),
        var(--bg);
      color:var(--accent);
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
      overflow:hidden;
    }

    .alert {
      position:fixed;
      top:18px;
      left:50%;
      transform:translateX(-50%);
      padding:10px 14px;
      border-radius:10px;
      background:rgba(0,0,0,0.45);
      backdrop-filter: blur(4px);
      z-index:1000;
      display:inline-flex;
      align-items:center;
      gap:10px;
      min-width:220px;
      justify-content:center;
      animation: alert-in .28s ease both;
    }
    .alert.error{ border:1px solid rgba(255,80,80,0.12); }
    .alert.success{ border:1px solid rgba(110,231,183,0.08); }

    @keyframes alert-in {
      from { transform: translateX(-50%) translateY(-8px); opacity:0; }
      to   { transform: translateX(-50%) translateY(0); opacity:1; }
    }

    @keyframes shake {
      0%{ transform:translateX(-50%) translateX(0); }
      10%{ transform:translateX(-50%) translateX(-6px); }
      30%{ transform:translateX(-50%) translateX(6px); }
      50%{ transform:translateX(-50%) translateX(-4px); }
      70%{ transform:translateX(-50%) translateX(4px); }
      100%{ transform:translateX(-50%) translateX(0); }
    }
    .alert.shake { animation: alert-in .18s ease both, shake .5s ease; }

    .auth-container{
      position:relative;
      width:100%;
      height:100vh;
      display:flex;
      align-items:center;
      justify-content:center;
      gap:48px;
      padding:0 48px;
      box-sizing:border-box;
    }

    .panel-left{
      width:360px;
      display:flex;
      flex-direction:column;
      justify-content:center;
      align-items:flex-start;
      gap:12px;
      position: relative;
      z-index: 200; 
    }


    .logo, .panel-left h2, .motto-sub {
      position: relative;
      z-index: 210;
    }

    .logo {
      width:260px;
      height:260px;
      object-fit:cover;
      border-radius:18px;
      box-shadow:var(--soft-shadow);
      background:#ffffff15;
      border:3px solid rgba(255,255,255,0.25);
      display:block;
    }

    .panel-left h2 {
      margin: 0;
      font-size: 40px;
      font-weight: 900;
      text-transform: uppercase;
      color: #ffffff;
      letter-spacing: 1.5px;
      text-shadow:
        0 0 12px rgba(255,255,255,0.65),
        0 4px 14px rgba(0,0,0,0.9);
      opacity: 0.98;
      position: relative;
    }

    .panel-left h2::before,
    .panel-left h2::after {
      content: attr(data-text);
      position: absolute;
      top: 0; left: 0;
      width: 100%;
      color: #fff;
      background: transparent;
      pointer-events:none;
    }

    .panel-left h2::before {
      left: 2px;
      text-shadow: -2px 0 #00eaff;
      animation: glitch-1 2.5s infinite linear alternate-reverse;
    }

    .panel-left h2::after {
      left: -2px;
      text-shadow: -2px 0 #ff3bff;
      animation: glitch-2 3s infinite linear alternate;
    }

    @keyframes glitch-1 {
      0% { clip-path: inset(0 0 80% 0); transform: translate(-2px,-2px); }
      20% { clip-path: inset(10% 0 40% 0); transform: translate(2px,2px); }
      40% { clip-path: inset(40% 0 20% 0); transform: translate(-2px,2px); }
      60% { clip-path: inset(20% 0 60% 0); transform: translate(2px,-2px); }
      100% { clip-path: inset(0 0 0 0); transform: translate(0,0); }
    }

    @keyframes glitch-2 {
      0% { clip-path: inset(20% 0 60% 0); transform: translate(2px,-2px); }
      25% { clip-path: inset(0 0 80% 0); transform: translate(-2px,2px); }
      50% { clip-path: inset(60% 0 20% 0); transform: translate(1px,-1px); }
      75% { clip-path: inset(30% 0 30% 0); transform: translate(-1px,1px); }
      100% { clip-path: inset(0 0 0 0); transform: translate(0,0); }
    }

    .motto-sub{
      margin-top: 8px;
      font-size: 16px;
      font-weight: 500;
      color: var(--accent);
      opacity: 0.95;
      text-shadow: 0 2px 8px rgba(0,0,0,0.8);
      letter-spacing: 0.6px;
      position: relative;
    }

    .panel-right{position:relative;display:flex;align-items:center;justify-content:center;z-index:50}
    .auth-card{
      width:420px;
      padding:34px 28px;
      border-radius:14px;
      background: rgba(255,255,255,0.12);
      backdrop-filter: blur(15px);
      border: 1px solid rgba(255,255,255,0.18);
      box-shadow: 0 18px 55px rgba(0,0,0,0.6);
      transition: transform .18s, box-shadow .18s;
    }
    .auth-card:hover{ transform: translateY(-6px); box-shadow: 0 22px 65px rgba(2,6,23,0.75); }
    .auth-form{ display:flex; flex-direction:column; gap:12px; }
    .auth-form h2{ margin:0 0 6px 0; font-size:18px; }
    .auth-form label{ display:block; font-size:13px; margin-bottom:6px; color:var(--accent); opacity:.95; }
    .auth-form input[type="text"],
    .auth-form input[type="password"],
    .auth-form input[type="email"]{
      padding:10px 12px; border-radius:10px; border:1px solid rgba(255,255,255,0.06); background:rgba(255,255,255,0.02); color:var(--accent); outline:none; transition: transform .12s, box-shadow .12s;
    }
    .auth-form input:focus{ transform: translateY(-3px); box-shadow: 0 10px 30px rgba(2,6,23,0.6); border-color: rgba(255,255,255,0.12); }
    .primary{ padding:10px 14px; border-radius:10px; border:0; background: linear-gradient(90deg, rgba(99,102,241,0.95), rgba(124,58,237,0.9)); color:white; font-weight:600; cursor:pointer; transition: transform .12s, filter .12s; }
    .primary:active{ transform: scale(.99); }
    .switch-text{ font-size:13px; opacity:0.92; margin-top:6px; }
    .switch-text a{ color:inherit; text-decoration:underline; cursor:pointer; }
    .hidden{ display:none !important; }
    .social-row{ display:flex; gap:10px; margin-top:6px; }
    .social-btn{ flex:1; padding:8px; border-radius:8px; border:1px solid rgba(255,255,255,0.06); background:rgba(255,255,255,0.02); text-align:center; cursor:pointer; font-weight:600; font-size:13px; }

    .pw-meter { height:8px; border-radius:8px; background: rgba(255,255,255,0.06); overflow:hidden; margin-top:6px; }
    .pw-meter > i { display:block; height:100%; width:0%; transition: width .24s ease; background: linear-gradient(90deg, rgba(99,102,241,0.95), rgba(124,58,237,0.9)); }

    .notes-layer{ position:fixed; inset:0; pointer-events:none; z-index:10; overflow:hidden; }
    .note{
      position:absolute; width:120px; min-height:110px; padding:12px; border-radius:8px; box-shadow: 0 14px 40px rgba(2,6,23,0.45); transform-origin:center; display:flex;flex-direction:column;justify-content:flex-start;gap:6px; font-size:13px; color:#07111a; font-weight:600; opacity:.98; will-change:transform, left, top;
      transition: transform 220ms cubic-bezier(.2,.9,.3,1);
      background:#FFEDD5;
    }
    .note .pin{width:10px;height:10px;border-radius:50%;background:#111;opacity:.12;align-self:flex-end}

    .c1{ background:#FFEDD5 }
    .c2{ background:#FCE7F3 }
    .c3{ background:#E6FFFA }
    .c4{ background:#FEF3C7 }
    .c5{ background:#E8F0FF }


    @keyframes drift{
      0%{transform:translateY(0px) rotate(-1deg)}
      50%{transform:translateY(-18px) rotate(2deg)}
      100%{transform:translateY(0px) rotate(-1deg)}
    }


    @media (max-width:900px){
      .auth-container{ flex-direction:column; gap:18px; padding:28px; align-items:stretch; justify-content:flex-start; }
      .panel-left{ order:2; height:auto; align-items:center; text-align:center; }
      .panel-right{ order:1; }
      .auth-card{ width:100%; }
      .logo{ width:180px; height:180px; }
    }

    .sr-only {
      position:absolute;
      width:1px;
      height:1px;
      padding:0;
      margin:-1px;
      overflow:hidden;
      clip:rect(0,0,0,0);
      white-space:nowrap;
      border:0;
    }

   
    input:focus-visible, button:focus-visible {
      outline: 3px solid rgba(99,102,241,0.25);
      outline-offset: 3px;
    }

  </style>
</head>
<body>

  <?php if (isset($_GET['error'])): ?>
    <?php $safe = htmlspecialchars($_GET['error']); ?>
    <div class="alert error shake" role="alert" aria-live="assertive"><?= $safe ?></div>
  <?php elseif (isset($_GET['registered'])): ?>
    <div class="alert success" role="status" aria-live="polite">Registration successful! You can now log in.</div>
  <?php endif; ?>

  <div class="notes-layer" id="notes-layer" aria-hidden="true"></div>

  <div class="auth-container" id="auth-container">
    <div class="panel panel-left" aria-hidden="false">
      <img src="assets/logo.png" alt="Confusion Wall logo" class="logo" />
      <h2 data-text="Confusion Wall">Confusion Wall</h2>
      <p class="motto-sub">to confess or to confuse</p>
      <p style="opacity:.8; margin-top:8px; font-size:13px; max-width:320px;">
        An anonymous space to confess, confuse, and share small secrets. Be kind, stay safe — content is moderated.
      </p>
    </div>

    <div class="panel panel-right" aria-hidden="false">
      <div class="auth-card" role="region" aria-label="Authentication">

        <form id="login-form" action="auth/login.php" method="POST" class="auth-form" novalidate>
          <h2>Login</h2>

          <label for="login-username" class="sr-only">Username</label>
          <input id="login-username" type="text" name="username" placeholder="Username" required autocomplete="username" />

          <label for="login-password" class="sr-only">Password</label>
          <div style="position:relative;">
            <input id="login-password" type="password" name="password" placeholder="Password" required autocomplete="current-password" />
            <button type="button" class="social-btn" id="toggle-login-pw" aria-label="Show password" title="Show password" style="position:absolute; right:8px; top:6px; padding:6px 8px; font-size:12px;">Show</button>
          </div>

          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']); ?>">

          <button type="submit" class="primary">Login</button>

          <div style="display:flex; justify-content:space-between; align-items:center; margin-top:8px;">
            <p class="switch-text">No account? <a href="#" id="switch-to-register">Register</a></p>
            <div style="font-size:12px; opacity:.85">Forgot? <a href="forgot.php">Recover</a></div>
          </div>

          <div class="social-row" aria-hidden="true" style="margin-top:10px;">
            <div class="social-btn" title="Sign in with Google (placeholder)">Google</div>
            <div class="social-btn" title="Sign in with GitHub (placeholder)">GitHub</div>
          </div>
        </form>

  
        <form id="register-form" action="auth/register.php" method="POST" class="auth-form hidden" novalidate>
          <h2>Register</h2>

          <label for="reg-username" class="sr-only">Username</label>
          <input id="reg-username" type="text" name="username" placeholder="Username" required autocomplete="username" />

          <label for="reg-email" class="sr-only">Email</label>
          <input id="reg-email" type="email" name="email" placeholder="Email" required autocomplete="email" />

          <label for="reg-password" class="sr-only">Password</label>
          <div style="position:relative;">
            <input id="reg-password" type="password" name="password" placeholder="Password" required autocomplete="new-password" />
            <button type="button" class="social-btn" id="toggle-reg-pw" aria-label="Show password" title="Show password" style="position:absolute; right:8px; top:6px; padding:6px 8px; font-size:12px;">Show</button>
          </div>

          <div class="pw-meter" aria-hidden="true" id="pw-meter"><i></i></div>
          <div style="font-size:12px; opacity:.85; margin-top:6px;" id="pw-help">Use 8+ characters, mix letters, numbers, and symbols.</div>

          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']); ?>">

          <button type="submit" class="primary">Register</button>

          <p class="switch-text">Have an account? <a href="#" id="switch-to-login">Login</a></p>

          <div class="social-row" aria-hidden="true" style="margin-top:6px;">
            <div class="social-btn" title="Continue with Google (placeholder)">Google</div>
            <div class="social-btn" title="Continue with GitHub (placeholder)">GitHub</div>
          </div>
        </form>
      </div>
    </div>
  </div>

<script>
  
  const switchToRegister = document.getElementById('switch-to-register');
  const switchToLogin = document.getElementById('switch-to-login');
  const loginForm = document.getElementById('login-form');
  const registerForm = document.getElementById('register-form');

  if (switchToRegister) switchToRegister.addEventListener('click', (e)=>{ e.preventDefault(); loginForm.classList.add('hidden'); registerForm.classList.remove('hidden'); document.getElementById('reg-username').focus(); });
  if (switchToLogin) switchToLogin.addEventListener('click', (e)=>{ e.preventDefault(); registerForm.classList.add('hidden'); loginForm.classList.remove('hidden'); document.getElementById('login-username').focus(); });

  function togglePassword(btnId, inputId){
    const btn = document.getElementById(btnId);
    const input = document.getElementById(inputId);
    if (!btn || !input) return;
    btn.addEventListener('click', (e)=>{
      e.preventDefault();
      if (input.type === 'password') { input.type = 'text'; btn.textContent = 'Hide'; btn.setAttribute('aria-pressed','true'); }
      else { input.type = 'password'; btn.textContent = 'Show'; btn.setAttribute('aria-pressed','false'); }

      input.focus();
    });
  }
  togglePassword('toggle-login-pw', 'login-password');
  togglePassword('toggle-reg-pw', 'reg-password');

  const regPw = document.getElementById('reg-password');
  const pwMeterBar = document.querySelector('#pw-meter > i');
  const pwHelp = document.getElementById('pw-help');

  function scorePassword(pw) {

    let score = 0;
    if (!pw) return 0;
    if (pw.length >= 8) score += 30;
    if (pw.length >= 12) score += 10;
    if (/[a-z]/.test(pw)) score += 10;
    if (/[A-Z]/.test(pw)) score += 15;
    if (/[0-9]/.test(pw)) score += 15;
    if (/[^A-Za-z0-9]/.test(pw)) score += 20;
    return Math.min(score, 100);
  }

  function updatePwMeter(){
    const val = regPw.value;
    const s = scorePassword(val);
    pwMeterBar.style.width = s + '%';
    if (s < 40) { pwHelp.textContent = 'Weak — try using 8+ chars, add numbers/symbols.'; }
    else if (s < 70) { pwHelp.textContent = 'Okay — add length and a symbol to strengthen.'; }
    else { pwHelp.textContent = 'Strong password!'; }
  }

  if (regPw) {
    regPw.addEventListener('input', () => updatePwMeter());

    window.addEventListener('load', updatePwMeter);
  }

  (function(){
    const layer = document.getElementById('notes-layer');
    if (!layer) return;
    const colors = ['c1','c2','c3','c4','c5'];
    const messages = [
      'psst...','confess','secret','oops','maybe',
      'no regrets','why tho?','yikes','lol','uh-oh',
      'spill it','tea?','bruh','plot twist','idk'
    ];

    const baseCount = 12; 
    const count = baseCount + Math.floor(window.innerWidth / 240);
    const notes = [];
    const random = (min,max)=> Math.random()*(max-min)+min;

    function isOverlapping(el, others){
      const r1 = el.getBoundingClientRect();
      return others.some(o=>{
        const r2 = o.el.getBoundingClientRect();
        return !(r1.right < r2.left || r1.left > r2.right || r1.bottom < r2.top || r1.top > r2.bottom);
      });
    }

    for(let i=0;i<count;i++){
      const n = document.createElement('div');
      const rot = random(-10,10);

      n.className = 'note ' + colors[i % colors.length];
      n.innerHTML = `
        <div class="pin" aria-hidden="true"></div>
        <div style="font-size:12px;opacity:.9">${messages[Math.floor(random(0,messages.length))]}</div>
      `;

      let tries = 0;
      do {
        n.style.left = (random(2,88)) + '%';
        n.style.top = (random(3,84)) + '%';
        layer.appendChild(n);
        tries++;
      } while (isOverlapping(n, notes) && tries < 8);

      n.style.width = (random(100,160)) + 'px';
      n.dataset.rotation = rot.toFixed(1);
      n.style.transform = `rotate(${n.dataset.rotation}deg)`;
      n.style.animation = `drift ${random(8,20)}s ease-in-out ${random(0,6)}s infinite`;
      n.style.opacity = (random(0.8,1)).toFixed(2);

      notes.push({el:n});
    }

    let mouse = {x: window.innerWidth/2, y: window.innerHeight/2};
    const maxRepel = 70;
    const influenceRadius = 200;

    function onMove(e){
      const mx = e.clientX || (e.touches && e.touches[0] && e.touches[0].clientX) || mouse.x;
      const my = e.clientY || (e.touches && e.touches[0] && e.touches[0].clientY) || mouse.y;
      mouse.x = mx; mouse.y = my;

      notes.forEach(nObj =>{
        const rect = nObj.el.getBoundingClientRect();
        const cx = rect.left + rect.width/2;
        const cy = rect.top + rect.height/2;
        const dx = cx - mx;
        const dy = cy - my;
        const dist = Math.sqrt(dx*dx + dy*dy);

        if(dist < influenceRadius){
          const strength = (1 - dist/influenceRadius);
          const tx = (dx/dist || 0) * (maxRepel * strength);
          const ty = (dy/dist || 0) * (maxRepel * strength * 0.6);
          nObj.el.style.transform = `translate(${tx.toFixed(1)}px, ${ty.toFixed(1)}px) rotate(${nObj.el.dataset.rotation}deg)`;
          nObj.el.style.zIndex = 20;
        } else {
          nObj.el.style.transform = `rotate(${nObj.el.dataset.rotation}deg)`;
          nObj.el.style.zIndex = 10;
        }
      });
    }

    let raf = null;
    window.addEventListener('mousemove', (e)=>{ if(raf) cancelAnimationFrame(raf); raf = requestAnimationFrame(()=>onMove(e)); });
    window.addEventListener('touchmove', (e)=>{ if(raf) cancelAnimationFrame(raf); raf = requestAnimationFrame(()=>onMove(e)); }, {passive:true});

    document.addEventListener('visibilitychange', () => {
      const paused = document.hidden;
      notes.forEach(nObj => nObj.el.style.animationPlayState = paused ? 'paused' : 'running' );
    }, false);

    layer.style.pointerEvents = 'none';
  })();

  (function(){
    const regForm = document.getElementById('register-form');
    if (!regForm) return;
    regForm.addEventListener('submit', (e) => {
    
      const pw = document.getElementById('reg-password').value || '';
      if (pw.length < 8) {
        e.preventDefault();
        showTempAlert('Password must be at least 8 characters.', true);
        document.getElementById('reg-password').focus();
        return false;
      }
  
      return true;
    });
  })();


  function showTempAlert(msg, isError=false, duration=3200){
    const el = document.createElement('div');
    el.className = 'alert ' + (isError ? 'error shake' : 'success');
    el.setAttribute('role', isError ? 'alert' : 'status');
    el.setAttribute('aria-live', isError ? 'assertive' : 'polite');
    el.textContent = msg;
    document.body.appendChild(el);
    setTimeout(()=> {
      el.style.opacity = '0';
      setTimeout(()=> el.remove(), 360);
    }, duration);
  }


  window.addEventListener('load', ()=> {
    const u = document.getElementById('login-username');
    if (u) u.focus();
  });

</script>

</body>
</html>
