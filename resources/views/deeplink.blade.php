<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Opening App...</title>

    <!-- Basic SEO & Social Preview -->
    <meta property="og:title" content="Opening {{ config('app.name') }}">
    <meta property="og:description" content="We are redirecting you to the app or web version.">
    <meta property="og:image" content="{{ asset('logo.png') }}">
    <meta name="description" content="Redirecting to {{ config('app.name') }}">

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon" />

    <style>
        body {
            font-family: system-ui, sans-serif;
            text-align: center;
            padding: 50px 20px;
            background: #f7f8fa;
            color: #333;
        }
        .spinner {
            width: 40px; height: 40px;
            margin: 20px auto;
            border: 4px solid #ddd;
            border-top: 4px solid #007bff;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }
        @keyframes spin { 100% { transform: rotate(360deg); } }
        a.btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
        }
    </style>
</head>
<body>

    <h2>Opening {{ config('app.name') }}...</h2>
    <p>If the app doesn’t open automatically, you’ll be redirected to the web version.</p>

    <div class="spinner"></div>

    <p>You can also <a class="btn" href="{{ $fallbackUrl }}">open the web version</a> manually.</p>

    <script>
        (function() {
            var customScheme = @json($customScheme);
            var fallbackUrl  = @json($fallbackUrl);

            var start = Date.now();

            // Detect platform
            var ua = navigator.userAgent.toLowerCase();
            var isIOS = /iphone|ipad|ipod/.test(ua);
            var isAndroid = /android/.test(ua);

            // Try to open app
            window.location = customScheme;

            // If app not installed → fallback after ~1.2s
            setTimeout(function() {
                var elapsed = Date.now() - start;

                // If still on this page → open fallback
                if (elapsed < 1500) {
                    window.location.href = fallbackUrl;
                }
            }, 1200);

            // Special case for iOS Safari (needs delay)
            if (isIOS) {
                // iOS sometimes needs an invisible iframe trick
                var iframe = document.createElement('iframe');
                iframe.style.display = 'none';
                iframe.src = customScheme;
                document.body.appendChild(iframe);

                setTimeout(function() {
                    window.location.href = fallbackUrl;
                }, 1500);
            }

        })();
    </script>

</body>
</html>
