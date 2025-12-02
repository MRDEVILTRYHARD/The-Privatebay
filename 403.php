<?php
require 'vendor/autoload.php';
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

$appName = $_ENV['APP_NAME'] ?? getenv('APP_NAME') ?? 'DefaultAppName';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>403 - Forbidden</title>
  <style>
    :root{--bg1:#0f0f0f;--bg2:#1a1a1a;--accent:#ff6a00;--muted:#9a9a9a}
    *{box-sizing:border-box}
    html,body{height:100%;margin:0}
    body{
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(180deg,var(--bg2) 0%,var(--bg1) 100%);
      color:#fff;display:flex;align-items:center;justify-content:center;padding:24px;
    }
    .panel{
      width:100%;max-width:980px;border-radius:14px;padding:28px;display:flex;gap:24px;align-items:center;
      background:linear-gradient(180deg,rgba(255,106,0,0.02),rgba(0,0,0,0.18));box-shadow:0 12px 48px rgba(0,0,0,0.6);
      border:1px solid rgba(255,106,0,0.06)
    }
    .hero{flex:1;min-width:0}
    .hero h1{margin:0;font-size:clamp(3rem,8vw,6rem);color:var(--accent);line-height:1}
    .hero h2{margin:6px 0 12px 0;font-size:clamp(1rem,3vw,1.6rem);color:#ddd;font-weight:600}
    .hero p{margin:0;color:var(--muted)}
    .actions{display:flex;flex-direction:column;gap:12px;align-items:flex-end}
    .actions a{background:var(--accent);color:#111;padding:10px 18px;border-radius:10px;text-decoration:none;font-weight:700;box-shadow:0 6px 18px rgba(255,106,0,0.12);transition:transform .18s ease}
    .actions a:hover{transform:translateY(-3px)}
    .small-note{font-size:0.85rem;color:var(--muted);margin-top:8px}

    /* Responsive stacking */
    @media (max-width:820px){
      .panel{flex-direction:column;align-items:center;text-align:center}
      .actions{align-items:center;width:100%}
      .actions a{width:100%;max-width:360px}
    }
  </style>
</head>
<body>
  <div class="panel" role="main">
    <div class="hero">
      <h1>403</h1>
      <h2>Access Forbidden</h2>
      <p>Sorry — you don’t have permission to view this page. If you think this is an error, try returning to the homepage or contact the site administrator.</p>
      <div class="small-note">Return to <?php echo htmlspecialchars($appName); ?></div>
    </div>
    <div class="actions" aria-hidden="false">
      <a href="/">Go to Home</a>
      <a href="/" style="background:transparent;border:1px solid rgba(255,106,0,0.08);color:#ddd;padding:8px 14px;border-radius:8px;font-weight:600">Reload</a>
    </div>
  </div>
</body>
</html>
