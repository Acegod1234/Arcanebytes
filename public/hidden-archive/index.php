<?php
$db_path = __DIR__ . '/../../src/challenge.sqlite';
$flag = '';
$error = '';
$success = false;

// Init DB if needed
if (!file_exists($db_path)) {
    include __DIR__ . '/../../src/init_db.php';
}

$db = new SQLite3($db_path);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = trim($_POST['passphrase'] ?? '');
    $stmt = $db->prepare("SELECT value FROM config WHERE key = 'passphrase'");
    $res = $stmt->execute();
    $row = $res->fetchArray(SQLITE3_ASSOC);
    $correct = $row['value'] ?? '';

    if ($input === $correct) {
        $flagStmt = $db->prepare("SELECT value FROM config WHERE key = 'flag'");
        $flagRes = $flagStmt->execute();
        $flagRow = $flagRes->fetchArray(SQLITE3_ASSOC);
        $flag = $flagRow['value'] ?? '';
        $success = true;

        // Log the submission
        $db->prepare("INSERT INTO submissions (passphrase) VALUES (:p)")
           ->bindValue(':p', $input, SQLITE3_TEXT);
    } else {
        $error = $input === '' ? 'Passphrase cannot be empty.' : 'Incorrect passphrase. Did you decode the key correctly?';
    }
}

function h($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ArcaneBytes — Hidden Archive</title>
<link href="https://fonts.googleapis.com/css2?family=VT323&family=Share+Tech+Mono&family=Inconsolata:wght@400;700&display=swap" rel="stylesheet">
<style>
  :root {
    --green:#00ff41; --green2:#00cc33; --green3:#008f11; --green4:#003b0a;
    --bg:#0a0f0a; --bg2:#0d150d; --panel:#0f1a0f; --border:#1a3d1a;
    --amber:#ffb000; --text:#c8ffc8; --text2:#7acc7a; --text3:#3a7a3a; --dim:#1f3d1f;
    --danger:#ff3860;
  }
  * { margin:0; padding:0; box-sizing:border-box; }
  body { background:var(--bg); color:var(--text); font-family:'Share Tech Mono',monospace; min-height:100vh; display:flex; flex-direction:column; align-items:center; justify-content:center; overflow-x:hidden; }
  body::before {
    content:''; position:fixed; inset:0;
    background:repeating-linear-gradient(0deg,transparent,transparent 2px,rgba(0,0,0,0.08) 2px,rgba(0,0,0,0.08) 4px);
    pointer-events:none; z-index:1000;
  }
  body::after {
    content:''; position:fixed; inset:0;
    background:radial-gradient(ellipse at center, transparent 60%, rgba(0,0,0,0.7) 100%);
    pointer-events:none; z-index:999;
  }
  .grid-bg {
    position:fixed; inset:0;
    background-image:linear-gradient(rgba(0,255,65,0.03) 1px,transparent 1px),linear-gradient(90deg,rgba(0,255,65,0.03) 1px,transparent 1px);
    background-size:32px 32px; z-index:0;
  }

  .container {
    position:relative; z-index:1;
    width:100%; max-width:560px;
    padding:24px;
    animation: fadeIn 0.6s ease;
  }

  .archive-header {
    text-align:center;
    margin-bottom:32px;
  }
  .archive-icon {
    font-family:'VT323',monospace;
    font-size:64px;
    color:var(--green3);
    line-height:1;
    text-shadow:0 0 20px var(--green3);
    margin-bottom:8px;
    animation: pulse 2s ease-in-out infinite;
  }
  @keyframes pulse { 0%,100%{text-shadow:0 0 20px var(--green3)} 50%{text-shadow:0 0 40px var(--green),0 0 60px var(--green3)} }

  .archive-title {
    font-family:'VT323',monospace;
    font-size:32px;
    color:var(--green);
    letter-spacing:4px;
    text-shadow:0 0 10px var(--green3);
    margin-bottom:6px;
  }
  .archive-sub {
    font-size:11px;
    color:var(--text3);
    letter-spacing:3px;
  }

  .panel {
    background:var(--panel);
    border:1px solid var(--border);
    border-radius:4px;
    overflow:hidden;
    box-shadow:0 0 40px rgba(0,255,65,0.06), 0 0 80px rgba(0,0,0,0.6);
  }
  .panel-head {
    background:var(--dim);
    padding:12px 20px;
    border-bottom:1px solid var(--border);
    font-size:11px;
    color:var(--text3);
    letter-spacing:2px;
    display:flex; align-items:center; gap:10px;
  }
  .panel-body { padding:28px; }

  .learn-box {
    background:rgba(0,255,65,0.03);
    border:1px solid rgba(0,255,65,0.1);
    border-left:3px solid var(--green3);
    border-radius:3px;
    padding:14px 16px;
    margin-bottom:24px;
    font-size:12px;
    color:var(--text2);
    line-height:1.8;
  }
  .learn-box strong { color:var(--green); }

  .field-label {
    font-size:10px;
    color:var(--text3);
    letter-spacing:3px;
    text-transform:uppercase;
    margin-bottom:8px;
    display:block;
  }
  .passphrase-input {
    width:100%;
    background:rgba(0,10,0,0.8);
    border:1px solid var(--border);
    border-radius:3px;
    padding:12px 16px;
    color:var(--green);
    font-family:'Share Tech Mono',monospace;
    font-size:14px;
    outline:none;
    transition:all 0.2s;
    margin-bottom:16px;
    letter-spacing:1px;
  }
  .passphrase-input:focus {
    border-color:var(--green3);
    box-shadow:0 0 0 2px rgba(0,255,65,0.08), inset 0 0 10px rgba(0,60,10,0.3);
  }
  .passphrase-input::placeholder { color:var(--text3); opacity:0.5; }

  .btn-unlock {
    width:100%;
    padding:12px;
    background:linear-gradient(135deg, var(--green4), #001a05);
    border:1px solid var(--green3);
    border-radius:3px;
    color:var(--green);
    font-family:'VT323',monospace;
    font-size:22px;
    letter-spacing:4px;
    cursor:pointer;
    transition:all 0.2s;
  }
  .btn-unlock:hover {
    background:linear-gradient(135deg, #005010, var(--green4));
    box-shadow:0 0 16px rgba(0,255,65,0.2);
  }

  .error-msg {
    background:rgba(255,56,96,0.08);
    border:1px solid rgba(255,56,96,0.25);
    border-radius:3px;
    padding:10px 14px;
    font-size:12px;
    color:var(--danger);
    margin-bottom:16px;
  }

  /* Success state */
  .success-box {
    text-align:center;
    padding:8px 0;
  }
  .success-ascii {
    font-family:'VT323',monospace;
    font-size:16px;
    color:var(--green3);
    line-height:1.4;
    margin-bottom:20px;
    white-space:pre;
  }
  .success-title {
    font-family:'VT323',monospace;
    font-size:28px;
    color:var(--green);
    letter-spacing:3px;
    margin-bottom:16px;
    text-shadow:0 0 10px var(--green3);
  }
  .flag-reveal {
    background:#010f01;
    border:2px solid var(--green);
    border-radius:4px;
    padding:18px 20px;
    margin:16px 0;
    box-shadow:0 0 30px rgba(0,255,65,0.2);
    animation: flagGlow 2s ease-in-out infinite;
  }
  @keyframes flagGlow {
    0%,100%{box-shadow:0 0 20px rgba(0,255,65,0.15)}
    50%{box-shadow:0 0 40px rgba(0,255,65,0.35)}
  }
  .flag-label {
    font-size:10px;
    color:var(--text3);
    letter-spacing:3px;
    margin-bottom:10px;
  }
  .flag-value {
    font-family:'Share Tech Mono',monospace;
    font-size:15px;
    color:var(--green);
    word-break:break-all;
    letter-spacing:1px;
    text-shadow:0 0 8px rgba(0,255,65,0.4);
  }
  .congrats-msg {
    font-size:12px;
    color:var(--text2);
    line-height:1.8;
    margin-top:16px;
  }
  .congrats-msg strong { color:var(--amber); }

  .back-link {
    display:block;
    text-align:center;
    margin-top:20px;
    font-size:11px;
    color:var(--text3);
    text-decoration:none;
    letter-spacing:2px;
    transition:color 0.2s;
  }
  .back-link:hover { color:var(--green); }

  @keyframes fadeIn { from{opacity:0;transform:translateY(20px)} to{opacity:1;transform:translateY(0)} }
</style>
</head>
<body>
<div class="grid-bg"></div>

<div class="container">
  <div class="archive-header">
    <div class="archive-icon">[🔒]</div>
    <div class="archive-title">HIDDEN ARCHIVE</div>
    <div class="archive-sub">RESTRICTED ACCESS — PASSPHRASE REQUIRED</div>
  </div>

  <div class="panel">
    <div class="panel-head">
      <span>📁</span> ARCHIVE_GATE.php — AUTHENTICATION TERMINAL
    </div>
    <div class="panel-body">

      <?php if ($success): ?>
      <!-- SUCCESS -->
      <div class="success-box">
        <div class="success-ascii">
 ██████╗ ██╗  ██╗
██╔═══██╗██║ ██╔╝
██║   ██║█████╔╝
██║   ██║██╔═██╗
╚██████╔╝██║  ██╗
 ╚═════╝ ╚═╝  ╚═╝</div>
        <div class="success-title">ACCESS GRANTED</div>
        <div class="flag-reveal">
          <div class="flag-label">// FLAG RETRIEVED //</div>
          <div class="flag-value"><?= h($flag) ?></div>
        </div>
        <div class="congrats-msg">
          You've completed the challenge! Here's what you practised:<br><br>
          <strong>robots.txt</strong> → revealed hidden paths<br>
          <strong>/.well-known/security.txt</strong> → contained an encoded key<br>
          <strong>Base64 decoding</strong> → revealed the passphrase<br>
          <strong>Archive unlock</strong> → combined recon to get the flag<br><br>
          These are real techniques used in web pentesting every single day.
        </div>
      </div>

      <?php else: ?>
      <!-- FORM -->
      <div class="learn-box">
        <strong>You found the archive!</strong> This page was listed as <code>Disallow</code> in <code>robots.txt</code>.<br>
        Now you need the passphrase. Did you check <code>/.well-known/security.txt</code>?<br>
        The key there is encoded — decode it with <strong>Base64</strong> to get the passphrase.
      </div>

      <?php if ($error): ?>
      <div class="error-msg">⚠ <?= h($error) ?></div>
      <?php endif; ?>

      <form method="POST" action="" autocomplete="off">
        <label class="field-label" for="passphrase">DECODED PASSPHRASE</label>
        <input
          class="passphrase-input"
          type="text"
          id="passphrase"
          name="passphrase"
          placeholder="enter decoded passphrase..."
          autocomplete="off"
          value="<?= h($_POST['passphrase'] ?? '') ?>">
        <button type="submit" class="btn-unlock">UNLOCK ARCHIVE</button>
      </form>
      <?php endif; ?>

    </div>
  </div>

  <a href="/" class="back-link">← BACK TO MISSION BRIEFING</a>
</div>
</body>
</html>
