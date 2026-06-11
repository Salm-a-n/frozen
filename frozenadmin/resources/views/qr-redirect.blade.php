
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Redirecting...</title>
  <script>
    // Detect mobile devices
    var isMobile = /Android|iPhone|iPad|iPod/.test(navigator.userAgent);

    // Detect likely QR scan
    var ref = document.referrer || "";
    var excludedApps = ["whatsapp://", "mailto:", "tg://", "fb-messenger://", "line://"];
    var isQRScan = (!ref || ref === "" || ref === "about:blank") &&
                   !excludedApps.some(function(app) { return ref.startsWith(app); });

    // Prevent repeated redirect
    var alreadyRedirected = sessionStorage.getItem("qrRedirected");

    if (isMobile && isQRScan && !alreadyRedirected) {
        // QR scan → redirect to rewards page
        sessionStorage.setItem("qrRedirected", "true");
        window.location.href = "/get-rewards";
    } else {
        // Manual visit → redirect to homepage
        window.location.href = "/Welcome-Frozen-Home-Page";
    }
  </script>
</head>
<body>
  <p>Redirecting...</p>
</body>
</html>
