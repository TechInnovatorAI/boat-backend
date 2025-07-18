<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reset Password</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body {
      font-family: sans-serif;
      text-align: center;
      padding: 2rem;
    }
    .btn {
      display: inline-block;
      margin: 1rem;
      padding: 1rem 2rem;
      background: #007BFF;
      color: white;
      text-decoration: none;
      border-radius: 8px;
    }
  </style>
</head>
<body>

  <h2>Reset Your Password</h2>
  <p>If you have the app installed, it should open automatically.</p>

  <!-- Fallback actions -->
  <div id="fallback">
    <a class="btn" id="downloadBtn" href="https://cat0app.com/download">Download App</a>
    <a class="btn" id="webResetBtn" href="#">Reset on Web</a>
  </div>

  <script>
    // Extract query params (token & screen)
    const params = new URLSearchParams(window.location.search);
    const token = params.get("token");
    const screen = params.get("screen") || "resetPassword";

    // Construct your deep link
    const deepLink = `cat0app://reset-password?token=${token}&screen=${screen}`;

    // Try to open the app
    window.location.href = deepLink;

    // After 1.5s, if the app didn't open, show fallback
    setTimeout(() => {
      document.getElementById("fallback").style.display = "block";

      // Web reset link
      document.getElementById("webResetBtn").href =
        `/reset-password?token=${token}&screen=${screen}`;
    }, 1500);
  </script>

</body>
</html>
