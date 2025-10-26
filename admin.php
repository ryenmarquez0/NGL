<?php
session_start();

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: ../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Confusion Wall — Admin</title>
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
  font-family:'Inter',system-ui;
  color:var(--accent);
  background: radial-gradient(1200px 600px at 10% 10%, rgba(99,102,241,0.1), transparent),
              radial-gradient(900px 500px at 90% 90%, rgba(56,189,248,0.08), transparent),
              var(--bg);
  display:flex;
  flex-direction:column;
  min-height:100vh;
  overflow-x:hidden;
}

header {
  background: var(--glass-bg);
  border-bottom:1px solid var(--glass-border);
  padding:14px 28px;
  display:flex;
  justify-content:space-between;
  align-items:center;
  box-shadow:var(--soft-shadow);
  backdrop-filter:blur(var(--glass-blur));
}

header h1 {
  font-size:24px;
  font-weight:900;
  letter-spacing:1px;
  text-transform:uppercase;
}

header a {
  color:var(--accent);
  text-decoration:none;
  font-weight:600;
  padding:6px 12px;
  border-radius:8px;
  background: rgba(255,255,255,0.08);
  border:1px solid rgba(255,255,255,0.15);
  transition:0.2s;
}

header a:hover {
  background: rgba(255,255,255,0.15);
}

.layout {
  display:flex;
  flex:1;
  overflow:auto;
  padding:20px;
  gap:20px;
}

nav {
  width:200px;
  background: var(--glass-bg);
  border-right:1px solid var(--glass-border);
  border-radius:12px;
  padding:24px 16px;
  display:flex;
  flex-direction:column;
  gap:16px;
  backdrop-filter:blur(var(--glass-blur));
  box-shadow:var(--soft-shadow);
}

nav a {
  color:var(--accent);
  text-decoration:none;
  font-weight:600;
  opacity:.85;
  transition:0.2s;
}

nav a:hover { opacity:1; }

main {
  flex:1;
  display:flex;
  flex-direction:column;
  gap:40px;
}

section h2 {
  margin-top:0;
}

.grid {
  display:grid;
  grid-template-columns:repeat(auto-fill,minmax(180px,1fr));
  gap:20px;
}

.card {
  background:var(--glass-bg);
  border:1px solid var(--glass-border);
  border-radius:14px;
  padding:16px;
  box-shadow:var(--soft-shadow);
  backdrop-filter:blur(var(--glass-blur));
  transition: transform 0.2s, box-shadow 0.3s;
}

.card:hover {
  transform:translateY(-4px);
  box-shadow:0 16px 40px rgba(2,6,23,0.6);
}

.note {
  background:#FFEFD5;
  color:#111;
  border-radius:12px;
  padding:14px;
  box-shadow:var(--soft-shadow);
}

.account-card {
  text-align:center;
}

.account-card img {
  width:60px;
  height:60px;
  border-radius:50%;
  background:rgba(255,255,255,0.15);
  margin-bottom:8px;
}

.account-card button {
  margin-top:6px;
  background:rgba(99,102,241,0.9);
  border:none;
  color:white;
  padding:6px 10px;
  border-radius:8px;
  cursor:pointer;
}

.edit-form input {
  width:100%;
  padding:10px;
  margin-bottom:12px;
  border-radius:8px;
  border:1px solid rgba(255,255,255,0.1);
  background:rgba(255,255,255,0.04);
  color:var(--accent);
}

.edit-form button {
  padding:10px 14px;
  border:none;
  border-radius:8px;
  cursor:pointer;
  font-weight:600;
}

.save { background:rgba(99,102,241,0.9); color:white; }
.cancel { background:rgba(255,255,255,0.15); color:var(--accent); }
.delete { background:rgba(239,68,68,0.8); color:white; }

@media(max-width:600px) {
  nav { width:120px; padding:16px 8px; }
  .grid { grid-template-columns:repeat(auto-fill,minmax(140px,1fr)); }
}
</style>
</head>
<body>

<header>
  <h1>Admin</h1>
  <a href="index.php">Logout</a>
</header>

<div class="layout">
  <nav>
    <a href="#tracking">Tracking</a>
    <a href="#accounts">Accounts</a>
    <a href="#edit">Edit Account</a>
  </nav>

  <main>
    <section id="tracking">
      <h2>Tracking</h2>
      <div class="grid">
        <div class="card note">
          <p><strong>From:</strong> anon1@mail.com</p>
          <p>Hey there! 👋</p>
          <p><strong>To:</strong> user2@mail.com</p>
        </div>
        <div class="card note">
          <p><strong>From:</strong> anon2@mail.com</p>
          <p>Big secret... 🤫</p>
          <p><strong>To:</strong> user3@mail.com</p>
        </div>
      </div>
    </section>
    <section id="accounts">
      <h2>Accounts</h2>
      <div class="grid">
        <div class="card account-card">
          <img alt="">
          <p><strong>User One</strong></p>
          <p>one@mail.com</p>
          <button>Edit</button>
        </div>
        <div class="card account-card">
          <img alt="">
          <p><strong>User Two</strong></p>
          <p>two@mail.com</p>
          <button>Edit</button>
        </div>
      </div>
    </section>
    <section id="edit">
      <h2>Edit Account</h2>
      <form class="edit-form card">
        <img alt="" style="width:80px;height:80px;border-radius:50%;background:rgba(255,255,255,0.1);display:block;margin-bottom:10px;">
        <label>Name</label>
        <input type="text" value="User One">
        <label>Email</label>
        <input type="email" value="one@mail.com">
        <div style="display:flex;gap:10px;justify-content:flex-end;">
          <button type="button" class="cancel">Cancel</button>
          <button type="button" class="save">Save</button>
          <button type="button" class="delete">Delete</button>
        </div>
      </form>
    </section>
  </main>
</div>

</body>
</html>
