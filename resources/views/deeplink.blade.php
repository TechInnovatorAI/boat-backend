<!DOCTYPE html>
<html>
<head>
    <title>Redirecting...</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const appUrl = "{{ $customScheme }}";
            const fallbackUrl = "{{ $fallbackUrl }}";

            const start = Date.now();
            window.location.href = appUrl;

            setTimeout(function () {
                if (Date.now() - start < 2000) {
                    window.location.href = fallbackUrl;
                }
            }, 1500);
        });
    </script>
</head>
<body>
    <p>Opening app...</p>
</body>
</html>
