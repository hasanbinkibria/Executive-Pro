<?php 
require_once '../../includes/header.php'; 

// Permission: Only admins or the TV-Display account should access this
if (!has_permission('view_attendance')) {
    die("Unauthorized Display Access");
}

/**
 * SECURITY LOGIC
 * We generate a hash based on the current 30-second window.
 */
$secret_key = "EXEC_PRO_SECURE_TOKEN_2025";
$time_window = floor(time() / 30);
$encrypted_token = hash_hmac('sha256', $time_window, $secret_key);
?>

<div class="admin-wrapper" style="background: #0f172a; min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; color: white;">
    <div style="text-align: center; margin-bottom: 40px;">
        <h1 style="font-size: 3.5rem; font-weight: 800; margin: 0; letter-spacing: -2px;">SCAN TO CLOCK</h1>
        <p style="color: #94a3b8; font-size: 1.2rem;">ExecutivePro Digital Attendance System</p>
    </div>

    <div id="qr-container" style="background: white; padding: 40px; border-radius: 30px; box-shadow: 0 0 80px rgba(52, 152, 219, 0.3);">
        <div id="qrcode"></div>
    </div>

    <div style="margin-top: 40px; text-align: center;">
        <div id="timer-bar" style="width: 300px; height: 8px; background: #1e293b; border-radius: 10px; overflow: hidden; margin: 0 auto 15px;">
            <div id="timer-progress" style="width: 100%; height: 100%; background: #3b82f6; transition: width 1s linear;"></div>
        </div>
        <p id="timer-text" style="font-family: monospace; color: #3b82f6; font-weight: bold;">REFRESHING IN 30S</p>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    const token = "<?php echo $encrypted_token; ?>";
    let timeLeft = 30;

    // Generate QR
    new QRCode(document.getElementById("qrcode"), {
        text: token,
        width: 450,
        height: 450,
        colorDark : "#0f172a",
        colorLight : "#ffffff",
        correctLevel : QRCode.CorrectLevel.H
    });

    // Handle Countdown and Refresh
    const progress = document.getElementById('timer-progress');
    const timerText = document.getElementById('timer-text');

    setInterval(() => {
        timeLeft--;
        const percentage = (timeLeft / 30) * 100;
        progress.style.width = percentage + "%";
        timerText.innerText = `REFRESHING IN ${timeLeft}S`;

        if (timeLeft <= 0) {
            window.location.reload();
        }
    }, 1000);
</script>