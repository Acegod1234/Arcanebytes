<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ArcaneBytes — Beginner CTF</title>
<link href="https://fonts.googleapis.com/css2?family=VT323&family=Share+Tech+Mono&family=Inconsolata:wght@400;700&display=swap" rel="stylesheet">
<style>
  :root {
    --green: #00ff41;
    --green2: #00cc33;
    --green3: #008f11;
    --green4: #003b0a;
    --bg: #0a0f0a;
    --bg2: #0d150d;
    --panel: #0f1a0f;
    --border: #1a3d1a;
    --amber: #ffb000;
    --text: #c8ffc8;
    --text2: #7acc7a;
    --text3: #3a7a3a;
    --dim: #1f3d1f;
  }

  * { margin:0; padding:0; box-sizing:border-box; }

  body {
    background: var(--bg);
    color: var(--text);
    font-family: 'Share Tech Mono', monospace;
    min-height: 100vh;
    overflow-x: hidden;
    cursor: default;
  }

  /* CRT scanline effect */
  body::before {
    content: '';
    position: fixed;
    inset: 0;
    background: repeating-linear-gradient(
      0deg,
      transparent,
      transparent 2px,
      rgba(0,0,0,0.08) 2px,
      rgba(0,0,0,0.08) 4px
    );
    pointer-events: none;
    z-index: 1000;
  }

  /* CRT vignette */
  body::after {
    content: '';
    position: fixed;
    inset: 0;
    background: radial-gradient(ellipse at center, transparent 60%, rgba(0,0,0,0.7) 100%);
    pointer-events: none;
    z-index: 999;
  }

  /* Grid background */
  .grid-bg {
    position: fixed;
    inset: 0;
    background-image:
      linear-gradient(rgba(0,255,65,0.03) 1px, transparent 1px),
      linear-gradient(90deg, rgba(0,255,65,0.03) 1px, transparent 1px);
    background-size: 32px 32px;
    z-index: 0;
  }

  /* Nav */
  .nav {
    position: sticky; top: 0; z-index: 100;
    background: rgba(10,15,10,0.97);
    border-bottom: 1px solid var(--border);
    padding: 0 32px;
    display: flex; align-items: center; justify-content: space-between;
    height: 52px;
    backdrop-filter: blur(4px);
  }
  .nav-brand {
    font-family: 'VT323', monospace;
    font-size: 28px;
    color: var(--green);
    letter-spacing: 3px;
    text-shadow: 0 0 10px var(--green3);
  }
  .nav-brand span { color: var(--amber); }
  .nav-status {
    font-size: 11px;
    color: var(--text3);
    letter-spacing: 2px;
    display: flex; align-items: center; gap: 8px;
  }
  .blink-dot {
    width: 6px; height: 6px;
    background: var(--green);
    border-radius: 50%;
    animation: blink 1s step-end infinite;
    box-shadow: 0 0 6px var(--green);
  }
  @keyframes blink { 0%,100%{opacity:1} 50%{opacity:0} }

  /* Main layout */
  .main {
    position: relative; z-index: 1;
    max-width: 1100px; margin: 0 auto;
    padding: 48px 32px;
  }

  /* Hero terminal */
  .hero-terminal {
    background: var(--panel);
    border: 1px solid var(--border);
    border-radius: 4px;
    overflow: hidden;
    margin-bottom: 48px;
    box-shadow: 0 0 40px rgba(0,255,65,0.06), 0 0 80px rgba(0,0,0,0.6);
    animation: fadeIn 0.8s ease;
  }
  .terminal-titlebar {
    background: var(--dim);
    padding: 10px 16px;
    display: flex; align-items: center; gap: 10px;
    border-bottom: 1px solid var(--border);
  }
  .t-dot { width: 10px; height: 10px; border-radius: 50%; }
  .t-dot.r { background: #ff5f57; }
  .t-dot.y { background: #febc2e; }
  .t-dot.g { background: #28c840; }
  .t-title { font-size: 11px; color: var(--text3); letter-spacing: 2px; margin-left: 8px; }
  .terminal-body {
    padding: 28px 32px;
    font-family: 'Share Tech Mono', monospace;
    font-size: 14px;
    line-height: 1.9;
  }
  .t-prompt { color: var(--green); }
  .t-cmd { color: var(--text); }
  .t-output { color: var(--text2); }
  .t-comment { color: var(--text3); }
  .t-highlight { color: var(--amber); font-weight: bold; }
  .t-cursor {
    display: inline-block;
    width: 9px; height: 16px;
    background: var(--green);
    animation: blink 1s step-end infinite;
    vertical-align: middle;
    margin-left: 2px;
  }
  .t-line { margin-bottom: 2px; }
  .t-spacer { height: 10px; }

  /* Section title */
  .section-title {
    font-family: 'VT323', monospace;
    font-size: 22px;
    color: var(--green);
    letter-spacing: 3px;
    margin-bottom: 20px;
    display: flex; align-items: center; gap: 12px;
    text-shadow: 0 0 8px var(--green3);
  }
  .section-title::after {
    content: '';
    flex: 1;
    height: 1px;
    background: linear-gradient(90deg, var(--border), transparent);
  }

  /* Step cards */
  .steps-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 16px;
    margin-bottom: 48px;
  }
  .step-card {
    background: var(--panel);
    border: 1px solid var(--border);
    border-radius: 4px;
    padding: 20px;
    position: relative;
    overflow: hidden;
    animation: fadeUp 0.6s ease both;
    transition: border-color 0.2s, box-shadow 0.2s;
  }
  .step-card:hover {
    border-color: var(--green3);
    box-shadow: 0 0 20px rgba(0,255,65,0.07);
  }
  .step-card::before {
    content: '';
    position: absolute; top: 0; left: 0; right: 0; height: 2px;
    background: linear-gradient(90deg, var(--green3), transparent);
  }
  .step-card:nth-child(1) { animation-delay: 0.1s; }
  .step-card:nth-child(2) { animation-delay: 0.2s; }
  .step-card:nth-child(3) { animation-delay: 0.3s; }
  .step-card:nth-child(4) { animation-delay: 0.4s; }

  .step-num {
    font-family: 'VT323', monospace;
    font-size: 42px;
    color: var(--green4);
    line-height: 1;
    margin-bottom: 10px;
    text-shadow: 0 0 20px var(--green3);
  }
  .step-card:hover .step-num { color: var(--green3); }
  .step-title {
    font-size: 13px;
    color: var(--green);
    letter-spacing: 2px;
    margin-bottom: 8px;
    text-transform: uppercase;
  }
  .step-desc {
    font-size: 12px;
    color: var(--text3);
    line-height: 1.7;
  }
  .step-tag {
    display: inline-block;
    margin-top: 12px;
    font-size: 10px;
    letter-spacing: 1px;
    padding: 2px 8px;
    border: 1px solid var(--border);
    color: var(--text3);
    border-radius: 2px;
  }

  /* Info panel */
  .info-panel {
    background: var(--panel);
    border: 1px solid var(--border);
    border-left: 3px solid var(--green3);
    border-radius: 4px;
    padding: 20px 24px;
    margin-bottom: 32px;
    font-size: 13px;
    color: var(--text2);
    line-height: 1.8;
    animation: fadeUp 0.6s ease 0.5s both;
  }
  .info-panel .info-title {
    font-size: 11px;
    letter-spacing: 3px;
    color: var(--green);
    margin-bottom: 10px;
    text-transform: uppercase;
  }

  /* Hint box */
  .hint-box {
    background: rgba(255,176,0,0.04);
    border: 1px solid rgba(255,176,0,0.2);
    border-left: 3px solid var(--amber);
    border-radius: 4px;
    padding: 16px 20px;
    margin-bottom: 32px;
    font-size: 13px;
    color: rgba(255,176,0,0.8);
    line-height: 1.8;
    animation: fadeUp 0.6s ease 0.6s both;
  }
  .hint-box .hint-title {
    font-size: 10px;
    letter-spacing: 3px;
    color: var(--amber);
    margin-bottom: 8px;
  }

  /* Flag format */
  .flag-format {
    background: var(--panel);
    border: 1px solid var(--border);
    border-radius: 4px;
    padding: 20px 24px;
    display: flex; align-items: center; justify-content: space-between;
    animation: fadeUp 0.6s ease 0.7s both;
  }
  .ff-label { font-size: 10px; letter-spacing: 3px; color: var(--text3); margin-bottom: 6px; }
  .ff-value { font-size: 15px; color: var(--green); letter-spacing: 1px; }
  .ff-value span { color: var(--text3); }

  @keyframes fadeIn { from{opacity:0} to{opacity:1} }
  @keyframes fadeUp { from{opacity:0;transform:translateY(16px)} to{opacity:1;transform:translateY(0)} }

  /* Typing animation for terminal lines */
  .type-1 { animation: fadeIn 0.3s ease 0.3s both; }
  .type-2 { animation: fadeIn 0.3s ease 0.6s both; }
  .type-3 { animation: fadeIn 0.3s ease 0.9s both; }
  .type-4 { animation: fadeIn 0.3s ease 1.2s both; }
  .type-5 { animation: fadeIn 0.3s ease 1.5s both; }
  .type-6 { animation: fadeIn 0.3s ease 1.8s both; }
  .type-7 { animation: fadeIn 0.3s ease 2.1s both; }
  .type-8 { animation: fadeIn 0.3s ease 2.4s both; }
  .type-9 { animation: fadeIn 0.3s ease 2.7s both; }
  .type-10 { animation: fadeIn 0.3s ease 3.0s both; }
</style>
</head>
<body>
<div class="grid-bg"></div>

<nav class="nav">
  <div class="nav-brand">ARCANE<span>BYTES</span></div>
  <div class="nav-status">
    <span class="blink-dot"></span>
    BEGINNER CTF — RECON SERIES — CHALLENGE 01
  </div>
</nav>

<div class="main">

  <!-- Hero terminal -->
  <div class="hero-terminal">
    <div class="terminal-titlebar">
      <span class="t-dot r"></span>
      <span class="t-dot y"></span>
      <span class="t-dot g"></span>
      <span class="t-title">arcanebytes@ctf:~$ — MISSION BRIEFING</span>
    </div>
    <div class="terminal-body">
      <div class="t-line type-1"><span class="t-prompt">root@arcanebytes:~$</span> <span class="t-cmd">cat mission_brief.txt</span></div>
      <div class="t-spacer type-2"></div>
      <div class="t-line type-2"><span class="t-output">╔══════════════════════════════════════════════════════╗</span></div>
      <div class="t-line type-3"><span class="t-output">║         WELCOME TO ARCANEBYTES CTF — LEVEL 01        ║</span></div>
      <div class="t-line type-3"><span class="t-output">║              [ RECON &amp; DISCOVERY SERIES ]            ║</span></div>
      <div class="t-line type-4"><span class="t-output">╚══════════════════════════════════════════════════════╝</span></div>
      <div class="t-spacer type-4"></div>
      <div class="t-line type-5"><span class="t-output">This challenge is designed to teach you the fundamentals</span></div>
      <div class="t-line type-5"><span class="t-output">of web reconnaissance — the first step in any engagement.</span></div>
      <div class="t-spacer type-6"></div>
      <div class="t-line type-6"><span class="t-output">Before attacking a target, a good hacker always asks:</span></div>
      <div class="t-line type-7"><span class="t-highlight">  "What has the target already left exposed?"</span></div>
      <div class="t-spacer type-7"></div>
      <div class="t-line type-8"><span class="t-output">Every website leaves breadcrumbs. Standard files, hidden paths,</span></div>
      <div class="t-line type-8"><span class="t-output">encoded data — they're all out there waiting to be found.</span></div>
      <div class="t-spacer type-9"></div>
      <div class="t-line type-9"><span class="t-comment"># Your mission: find the hidden archive and unlock the flag.</span></div>
      <div class="t-line type-9"><span class="t-comment"># Start with the basics. What do you check FIRST on any website?</span></div>
      <div class="t-spacer type-10"></div>
      <div class="t-line type-10"><span class="t-prompt">root@arcanebytes:~$</span> <span class="t-cursor"></span></div>
    </div>
  </div>

  <!-- Step overview -->
  <div class="section-title">MISSION STAGES</div>
  <div class="steps-grid">
    <div class="step-card">
      <div class="step-num">01</div>
      <div class="step-title">Recon</div>
      <div class="step-desc">Every website has standard files that reveal hidden paths and secrets. Know where to look.</div>
      <span class="step-tag">robots.txt</span>
    </div>
    <div class="step-card">
      <div class="step-num">02</div>
      <div class="step-title">Discover</div>
      <div class="step-desc">Security-conscious sites publish contact info in a well-known standard location. Find it.</div>
      <span class="step-tag">.well-known/</span>
    </div>
    <div class="step-card">
      <div class="step-num">03</div>
      <div class="step-title">Decode</div>
      <div class="step-desc">Data on the web is often encoded, not encrypted. Decoding it reveals the key you need.</div>
      <span class="step-tag">base64</span>
    </div>
    <div class="step-card">
      <div class="step-num">04</div>
      <div class="step-title">Unlock</div>
      <div class="step-desc">Use what you've gathered to access the restricted archive and claim the flag.</div>
      <span class="step-tag">flag</span>
    </div>
  </div>

  <!-- Learning note -->
  <div class="info-panel">
    <div class="info-title">// WHAT YOU WILL LEARN</div>
    <strong style="color:var(--green)">robots.txt</strong> — A file that tells web crawlers which pages not to index. Ironically, it's a great map of things the site owner wants to hide.<br>
    <strong style="color:var(--green)">/.well-known/security.txt</strong> — An RFC 9116 standard file for publishing security contact info. Real pentesters always check it.<br>
    <strong style="color:var(--green)">Base64</strong> — A common encoding scheme. It's NOT encryption — anyone can decode it instantly. Spot it by the trailing <code style="color:var(--amber)">=</code> signs.
  </div>

  <!-- Hint -->
  <div class="hint-box">
    <div class="hint-title">// STARTING HINT</div>
    When you land on a new website, what's the very first file you should check? Think about what tells search engine bots where they're NOT allowed to go. Add it directly to this URL in your browser.
  </div>

  <!-- Flag format -->
  <div class="flag-format">
    <div>
      <div class="ff-label">FLAG FORMAT</div>
      <div class="ff-value">softwarica_ctf<span>{...}</span></div>
    </div>
    <div style="font-size:11px;color:var(--text3);letter-spacing:1px;text-align:right">
      DIFFICULTY: BEGINNER<br>
      CATEGORY: RECON<br>
      POINTS: 100
    </div>
  </div>

</div>
</body>
</html>
