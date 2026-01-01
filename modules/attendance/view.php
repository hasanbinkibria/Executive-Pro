<?php 
require_once '../../includes/header.php'; 

// 1. ENVIRONMENT SETUP
date_default_timezone_set('Asia/Dhaka');
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!has_permission('view_attendance')) {
    die("<div style='padding:50px; text-align:center;'><h2>Access Denied</h2><p>Please login via Ngrok.</p></div>");
}

$uid = (int)$_SESSION['user_id'];
$today = date('Y-m-d');

// Sync Database Session to Dhaka
mysqli_query($conn, "SET time_zone = '+06:00'");

// 2. FETCH SHIFT SETTINGS
$settings_res = mysqli_query($conn, "SELECT * FROM attendance_settings");
$settings = [];
while($row = mysqli_fetch_assoc($settings_res)) {
    $settings[$row['setting_key']] = $row['setting_value'];
}
$shift_start_time = $settings['shift_start'] ?? '09:00:00';

// 3. FETCH PROGRESS DATA
$first_in_query = mysqli_query($conn, "SELECT time FROM attendance WHERE user_id = $uid AND date = '$today' AND log_type = 'in' ORDER BY id ASC LIMIT 1");
$first_in = mysqli_fetch_assoc($first_in_query);

// 4. FETCH ACTIVITY LOG
$logs_query = mysqli_query($conn, "SELECT * FROM attendance WHERE user_id = $uid AND date = '$today' ORDER BY id DESC");
?>

<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">

<style>
    :root { --primary: #3498db; --success: #2ecc71; --dark: #1e293b; --bg: #f4f7fe; }
    body { background: var(--bg); font-family: 'Inter', sans-serif; margin: 0; }
    .att-wrapper { padding: 15px; max-width: 480px; margin: auto; }
    
    .card { background: #fff; border-radius: 25px; padding: 25px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); margin-bottom: 20px; text-align: center; }
    .time-display { font-size: 3rem; font-weight: 800; color: var(--dark); margin: 10px 0; }
    
    #reader { width: 100% !important; border-radius: 20px; overflow: hidden; display: none; margin-top: 15px; background: #000; min-height: 320px; border: 2px solid #e2e8f0 !important; }
    
    .action-btn { 
        background: var(--primary); color: white; border: none; padding: 18px 0; 
        border-radius: 15px; font-size: 18px; font-weight: 700; width: 100%; cursor: pointer;
        box-shadow: 0 5px 15px rgba(52,152,219,0.3);
    }

    #success-modal {
        display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%;
        background: rgba(15, 23, 42, 0.85); backdrop-filter: blur(5px);
    }
    .modal-content {
        background: white; margin: 40% auto; padding: 30px; border-radius: 30px;
        width: 80%; max-width: 320px; text-align: center; animation: pop 0.3s ease;
    }
    @keyframes pop { from { transform: scale(0.8); opacity: 0; } to { transform: scale(1); opacity: 1; } }
    .icon-circle { width: 70px; height: 70px; background: var(--success); color: white; font-size: 35px; line-height: 70px; border-radius: 50%; margin: 0 auto 15px; }

    .progress-container { margin-top: 20px; text-align: left; }
    .progress-bar { width: 100%; height: 8px; background: #edf2f7; border-radius: 10px; overflow: hidden; margin-top: 5px; }
    .progress-fill { height: 100%; background: var(--primary); transition: width 1s ease; }

    .log-row { display: flex; justify-content: space-between; align-items: center; padding: 12px 0; border-bottom: 1px solid #f1f5f9; }
    .type-badge { padding: 4px 10px; border-radius: 8px; font-size: 10px; font-weight: bold; text-transform: uppercase; }
    .badge-in { background: #dcfce7; color: #166534; }
    .badge-out { background: #f1f5f9; color: #475569; }
</style>

<div class="att-wrapper">
    <div id="success-modal">
        <div class="modal-content">
            <div class="icon-circle">✓</div>
            <h2 id="modal-title" style="margin:0;">Attendance!</h2>
            <p id="modal-msg" style="color:#64748b; margin-top:8px;"></p>
        </div>
    </div>

    <div class="card">
        <p style="color: #94a3b8; font-weight: 700; margin: 0; text-transform: uppercase; font-size: 11px; letter-spacing: 1px;">
            <?php echo date('l, F d'); ?>
        </p>
        <div id="clock" class="time-display"><?php echo date('h:i A'); ?></div>
        
        <div style="font-size: 13px; color: #64748b; margin-bottom: 20px;">
            Shift Starts: <b><?php echo date('h:i A', strtotime($shift_start_time)); ?></b>
        </div>

        <button id="start-btn" onclick="initAttendanceSystem()" class="action-btn">📷 OPEN SCANNER</button>
        <div id="reader"></div>
        
        <?php if($first_in): ?>
            <div class="progress-container">
                <?php 
                    $elapsed = time() - strtotime($first_in['time']);
                    $percent = min(round(($elapsed / 32400) * 100), 100); 
                ?>
                <div style="display:flex; justify-content:space-between; font-size:11px; font-weight:bold;">
                    <span>DAY PROGRESS</span>
                    <span><?php echo $percent; ?>%</span>
                </div>
                <div class="progress-bar"><div class="progress-fill" style="width:<?php echo $percent; ?>%"></div></div>
            </div>
        <?php endif; ?>
    </div>

    <div class="card" style="text-align: left; padding: 20px;">
        <h4 style="margin: 0 0 15px 0; color: #64748b; font-size: 12px; letter-spacing: 1px;">TODAY'S ACTIVITY LOG</h4>
        <?php if(mysqli_num_rows($logs_query) == 0): ?>
            <p style="color:#94a3b8; font-size:13px; text-align:center;">No activity recorded today.</p>
        <?php else: ?>
            <?php while($l = mysqli_fetch_assoc($logs_query)): ?>
                <div class="log-row">
                    <div>
                        <span class="type-badge <?php echo $l['log_type'] == 'in' ? 'badge-in' : 'badge-out'; ?>">
                            <?php echo $l['log_type']; ?>
                        </span>
                        <?php if($l['status'] == 'Late'): ?>
                            <small style="color:#e74c3c; font-weight:bold; margin-left:5px;">(LATE)</small>
                        <?php endif; ?>
                    </div>
                    <div style="font-weight: 700; color: #1e293b;">
                        <?php echo date('h:i:s A', strtotime($l['time'])); ?>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</div>

<script src="../../assets/js/fingerprint.js"></script>
<script src="https://unpkg.com/html5-qrcode"></script>

<script>
    setInterval(() => {
        document.getElementById('clock').innerText = new Date().toLocaleTimeString('en-US', {hour: '2-digit', minute:'2-digit', hour12: true});
    }, 1000);

    function showSuccess(msg) {
        document.getElementById('modal-msg').innerText = msg;
        document.getElementById('success-modal').style.display = 'block';
        setTimeout(() => location.reload(), 2500);
    }

    async function initAttendanceSystem() {
        // 1. Check if libraries are loaded
        if (typeof FingerprintJS === 'undefined' || typeof Html5Qrcode === 'undefined') {
            alert("Security libraries are not loaded. Check internet connection.");
            return;
        }

        try {
            // 2. Get Device ID
            const fp = await FingerprintJS.load();
            const result = await fp.get();
            const deviceId = result.visitorId;

            // 3. UI Transition
            document.getElementById('start-btn').style.display = 'none';
            document.getElementById('reader').style.display = 'block';

            // 4. Initialize Scanner directly (Removing the double-probe)
            const html5QrCode = new Html5Qrcode("reader");
            const config = { fps: 20, qrbox: { width: 250, height: 250 } };

            html5QrCode.start(
                { facingMode: "environment" }, 
                config, 
                (text) => { 
                    html5QrCode.stop(); 
                    sendToBackend(text, deviceId); 
                }
            ).catch(err => {
                // Fallback for Desktop if 'environment' fails
                html5QrCode.start({ facingMode: "user" }, config, (text) => {
                    html5QrCode.stop();
                    sendToBackend(text, deviceId);
                });
            });
        } catch (err) {
            alert("System Error: " + err.message);
        }
    }

    function sendToBackend(token, devId) {
        const params = new URLSearchParams();
        params.append('token', token);
        params.append('device_id', devId);

        fetch('process_qr.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: params
        })
        .then(res => res.json())
        .then(data => {
            if(data.status === 'success') showSuccess(data.message);
            else { alert(data.message); location.reload(); }
        })
        .catch(err => {
            alert("Network Error: Could not connect to server.");
            location.reload();
        });
    }
</script>

<?php include '../../includes/footer.php'; ?>