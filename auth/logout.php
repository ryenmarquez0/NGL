<?php
session_start();


$_SESSION = [];
session_unset();
session_destroy();


if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Logging out | Confusion Wall</title>
<style>
:root {
  --bg:#0f1724;
  --glass-bg: rgba(255,255,255,0.08);
  --glass-border: rgba(255,255,255,0.18);
  --soft-shadow:0 8px 30px rgba(2,6,23,0.6);
  --glass-blur:12px;
}
body {
  margin:0;
  font-family:'Inter',sans-serif;
  background: radial-gradient(1200px 600px at 10% 10%, rgba(99,102,241,0.1), transparent),
              radial-gradient(900px 500px at 90% 90%, rgba(56,189,248,0.08), transparent),
              var(--bg);
  display:flex;
  justify-content:center;
  align-items:center;
  height:100vh;
  overflow:hidden;
  opacity:1;
  transition:opacity 0.5s ease;
}
body.fade-out { opacity:0; }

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


.logout-card {
  background: var(--glass-bg);
  border:1px solid var(--glass-border);
  backdrop-filter: blur(var(--glass-blur));
  padding: 40px 50px;
  border-radius:20px;
  box-shadow: var(--soft-shadow);
  text-align:center;
  color:white;
  z-index:200;
  position:relative;
}
.logout-card h1 {
  margin:0;
  font-size:24px;
  text-shadow:0 0 8px #38bdf8,0 0 15px #7b5fff;
}
</style>
</head>
<body>

<div class="notes-layer" id="notes-layer"></div>

<div class="logout-card">
  <h1>Logging out...</h1>
</div>

<script>

(function(){
  const layer = document.getElementById('notes-layer');
  const colors=['c1','c2','c3','c4','c5'];
  const msgs=['bye','see you','logout','✌','💌','oops','later'];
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


setTimeout(()=>{
  document.body.classList.add('fade-out');
  setTimeout(()=>{
 
    window.location.href='../index.php';
  },500); 
}, 1200);
</script>

</body>
</html>
