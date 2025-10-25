<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Confusion Wall</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>

:root {
  --bg:#0f1724;
  --accent:rgba(255,255,255,0.95);
  --glass-bg: rgba(255,255,255,0.08);
  --glass-border: rgba(255,255,255,0.18);
  --soft-shadow:0 8px 30px rgba(2,6,23,0.6);
  --glass-blur:12px;
}
body {
  margin:0;
  background: radial-gradient(1200px 600px at 10% 10%, rgba(99,102,241,0.1), transparent),
              radial-gradient(900px 500px at 90% 90%, rgba(56,189,248,0.08), transparent),
              var(--bg);
  font-family: 'Inter', system-ui;
  color:white;
  overflow-x:hidden;
}

.top-right {
  position:fixed;
  top:20px;
  right:20px;
  display:flex;
  gap:10px;
  z-index:300;
  opacity:0;
  transform: translateY(-10px);
  animation: fadeInDown 0.6s ease forwards;
  animation-delay:0.2s;
}
.top-right a {
  background: rgba(255,255,255,0.15);
  border:1px solid rgba(255,255,255,0.25);
  color:white;
  padding:10px 16px;
  border-radius:10px;
  backdrop-filter:blur(10px);
  text-decoration:none;
  font-weight:600;
  display:flex;
  align-items:center;
  gap:6px;
  transition: transform 0.2s, background 0.2s, box-shadow 0.3s;
}
.top-right a:hover {
  background: rgba(255,255,255,0.25);
  transform: translateY(-3px) scale(1.05);
  box-shadow: 0 0 15px rgba(255,255,255,0.6), 0 0 25px rgba(0,255,255,0.3), 0 0 35px rgba(255,0,255,0.3);
}
.top-right svg { width:16px; height:16px; fill:white; }

.notes-layer{
  position:fixed;
  inset:0;
  pointer-events:none;
  z-index:10;
}
.note{
  position:absolute;
  padding:12px;
  width:120px;
  min-height:110px;
  border-radius:8px;
  font-size:13px;
  font-weight:600;
  color:#07111a;
  display:flex;
  flex-direction:column;
  gap:6px;
  box-shadow:0 14px 40px rgba(2,6,23,0.45);
  opacity:0.95;
  transition:transform .3s;
}
.c1{background:#FFEDD5}
.c2{background:#FCE7F3}
.c3{background:#E6FFFA}
.c4{background:#FEF3C7}
.c5{background:#E8F0FF}

.header {
  text-align:center;
  padding:40px 20px 10px;
  z-index:100;
  position:relative;
  opacity:0;
  transform: translateY(20px);
  animation: fadeInUp 0.6s ease forwards;
  animation-delay:0.3s;
}
h1 {
  font-size:42px;
  text-transform:uppercase;
  position:relative;
  font-weight:900;
  text-shadow:0 0 8px #ff6b6b, 0 0 22px #ff735b, 0 0 38px #ff735b;
}
h1::before, h1::after { content: attr(data-text); position:absolute; left:0; top:0; }
h1::before { left:2px; text-shadow:-2px 0 #00eaff; animation:gl1 3s infinite linear alternate; }
h1::after { left:-2px; text-shadow:-2px 0 #ff3bff; animation:gl2 2.8s infinite linear alternate-reverse; }

@keyframes gl1 {
  0% {clip-path:inset(0 0 70% 0)}
  50% {clip-path:inset(20% 0 30% 0)}
  100% {clip-path:inset(0 0 0 0)}
}
@keyframes gl2 {
  0% {clip-path:inset(30% 0 40% 0)}
  50% {clip-path:inset(5% 0 80% 0)}
  100% {clip-path:inset(0 0 0 0)}
}

.wall {
  width:100%;
  max-width:900px;
  margin:0 auto;
  padding:20px 18px 80px;
  position:relative;
  z-index:200;
}
.post {
  background:var(--glass-bg);
  border:1px solid var(--glass-border);
  backdrop-filter:blur(var(--glass-blur));
  padding:20px 18px;
  border-radius:14px;
  box-shadow:var(--soft-shadow);
  margin-bottom:20px;
  opacity:0;
  transform: translateY(20px);
  animation:fadeInUp 0.5s ease forwards;
}
.post small { font-size:12px; opacity:0.75; margin-top:6px; display:block; }

@keyframes fadeInUp { to { opacity:1; transform:translateY(0); } }
@keyframes fadeInDown { to { opacity:1; transform:translateY(0); } }

@media(max-width:600px) {
  h1 {font-size:32px;}
  .top-right { flex-direction: column; right:10px; top:10px; }
}
</style>
</head>
<body>

<div class="top-right">
  <a href="send.php">
    <svg viewBox="0 0 24 24"><path d="M2 21l21-9L2 3v7l15 2-15 2z"/></svg>
    Send
  </a>
  <a href="settings.php">
    <svg viewBox="0 0 24 24"><path d="M12 8a4 4 0 100 8 4 4 0 000-8zm9.4 4a7.9 7.9 0 00-.1-1l2-1.5-2-3.5-2.4 1.4a7.9 7.9 0 00-1.7-.9l-.4-2.6h-4l-.4 2.6a7.9 7.9 0 00-1.7.9L5.8 4l-2 3.5 2 1.5a7.9 7.9 0 000 2l-2 1.5 2 3.5 2.4-1.4a7.9 7.9 0 001.7.9l.4 2.6h4l.4-2.6a7.9 7.9 0 001.7-.9l2.4 1.4 2-3.5-2-1.5z"/></svg>
    Settings
  </a>
  <a href="auth/logout.php">
    <svg viewBox="0 0 24 24"><path d="M16 17v-2h-5v-2h5v-2l5 3-5 3zm-6-10h-6v14h6v-2h-4V9h4V7z"/></svg>
    Logout
  </a>
</div>

<div class="notes-layer" id="notes-layer"></div>

<header class="header">
  <h1 data-text="Confusion Wall">Confusion Wall</h1>
  <p style="opacity:.85;margin-top:6px;">to confess or to confuse?</p>
</header>

<div class="wall">
  <div class="post" style="animation-delay:0.3s;">This is where a confession/note will appear on your wall UI.<small>Just now</small></div>
  <div class="post" style="animation-delay:0.5s;">Everything is just placeholder until DB is connected!<small>1 min ago</small></div>
</div>

<script>
(function(){
  const layer = document.getElementById('notes-layer');
  const colors=['c1','c2','c3','c4','c5'];
  const msgs=['hey','secret','hmm','spill it','lol','yikes','tea?','confess','plot twist'];
  const count=16;
  function rand(min,max){return Math.random()*(max-min)+min}
  for(let i=0;i<count;i++){
    const n=document.createElement('div');
    n.className='note '+colors[i%colors.length];
    n.textContent = msgs[Math.floor(Math.random()*msgs.length)];
    n.style.left = rand(5,90)+'%';
    n.style.top = rand(4,90)+'%';
    n.style.transform = `rotate(${rand(-8,8)}deg)`;
    n.style.animation = `dr ${rand(8,20)}s ease-in-out ${rand(0,5)}s infinite`;
    layer.appendChild(n);
  }
})();
</script>

</body>
</html>
