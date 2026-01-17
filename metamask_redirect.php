<?php
// metamask_redirect.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Open MetaMask</title>
  <style>
    body { font-family: Poppins, sans-serif; background:#f5f9ff; text-align:center; padding:40px; }
    .box { background:white; max-width:540px; margin:0 auto; padding:28px; border-radius:10px; box-shadow:0 6px 18px rgba(0,0,0,0.08); }
    .btn { display:inline-block; padding:10px 18px; margin-top:14px; border-radius:8px; text-decoration:none; color:#fff; background:#111; }
    .hint { margin-top:16px; color:#444; font-size:14px; }
    .error { color:#b00020; margin-top:12px; }
  </style>
</head>
<body>
  <div class="box">
    <h2>Open MetaMask</h2>
    <p class="hint">If you are on desktop Chrome with MetaMask installed, click the button below to open MetaMask.</p>

    <!-- Button that attempts to open the extension -->
    <a id="openExtBtn" class="btn" href="javascript:void(0)">Open MetaMask</a>

    <p class="hint">If nothing happens, your browser probably doesn't support opening extensions from this page (or MetaMask isn't installed).</p>
    <p class="error" id="errorMsg" style="display:none;"></p>
    <p style="margin-top:10px;font-size:13px;color:#666">Extension URL: <code>chrome-extension://nkbihfbeogaeaoehlefnkodbefgpgknn/home.html#</code></p>
  </div>

  <script>
    // The extension URL (desktop Chrome only)
    const extUrl = "chrome-extension://nkbihfbeogaeaoehlefnkodbefgpgknn/home.html#";

    const btn = document.getElementById('openExtBtn');
    const error = document.getElementById('errorMsg');

    btn.addEventListener('click', function(){
      // Try to open the extension by setting location.href (works only in some desktop Chrome setups)
      try {
        // Attempt direct navigation to the chrome-extension URL
        window.location.href = extUrl;

        // After a delay, show a friendly message — we can't reliably detect success
        setTimeout(function(){
          error.style.display = 'block';
          error.textContent = "If MetaMask did not open, please make sure you're using Chrome on desktop and MetaMask is installed.";
        }, 1200);
      } catch (e) {
        error.style.display = 'block';
        error.textContent = "Could not open extension from this browser. Please open MetaMask manually.";
      }
    });
  </script>
</body>
</html>
