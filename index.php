<?php
include 'db.php';
include 'mail_config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$msg = "";

if (isset($_POST['register_event'])) {
    $event_id = intval($_POST['event_id']);

    $check = $conn->prepare("SELECT id FROM registrations WHERE user_id = ? AND event_id = ? AND is_verified = 1");
    $check->bind_param("ii", $user_id, $event_id);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        $msg = "<p class='error'>You are already registered for this event!</p>";
    } else {
        $otp = rand(100000, 999999);
        $stmt = $conn->prepare("INSERT INTO registrations (user_id, event_id, otp, is_verified) VALUES (?, ?, ?, 0)");
        $stmt->bind_param("iis", $user_id, $event_id, $otp);
        if ($stmt->execute()) {
            $_SESSION['pending_reg_id'] = $stmt->insert_id;
            $body = "<h3>EventHub OTP Verification</h3><p>Your 6-digit OTP is: <b>$otp</b></p>";
            sendMail($_SESSION['email'], $_SESSION['name'], "Your Event Registration OTP", $body);
            $msg = "<p class='success'>OTP sent to your email (" . htmlspecialchars($_SESSION['email']) . "). Please verify below!</p>";
        }
    }
}

if (isset($_POST['verify_otp']) && isset($_SESSION['pending_reg_id'])) {
    $reg_id = $_SESSION['pending_reg_id'];
    $entered_otp = trim($_POST['otp']);

    $stmt = $conn->prepare("SELECT r.otp, e.title, e.event_date, e.start_time, e.end_time 
                            FROM registrations r JOIN events e ON r.event_id = e.id 
                            WHERE r.id = ? AND r.user_id = ?");
    $stmt->bind_param("ii", $reg_id, $user_id);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();

    if ($res && $res['otp'] === $entered_otp) {
        $token = "EVT-" . date("Y") . "-" . rand(1000, 9999);
        $upd = $conn->prepare("UPDATE registrations SET is_verified = 1, token = ? WHERE id = ?");
        $upd->bind_param("si", $token, $reg_id);
        $upd->execute();

        $body = "<h3>Registration Confirmed!</h3>
                 <p>Event: <b>{$res['title']}</b></p>
                 <p>Date: {$res['event_date']} ({$res['start_time']} - {$res['end_time']})</p>
                 <p>Your Entry Token: <b style='color:green;font-size:18px;'>$token</b></p>";
        sendMail($_SESSION['email'], $_SESSION['name'], "Event Confirmed - Token: $token", $body);

        unset($_SESSION['pending_reg_id']);
        $msg = "<p class='success'>Verified! Token <b>$token</b> generated & confirmation mail sent.</p>";
    } else {
        $msg = "<p class='error'>Invalid OTP! Please try again.</p>";
    }
}

$now = date('Y-m-d H:i:s');
$active_events = $conn->query("SELECT * FROM events WHERE CONCAT(event_date, ' ', end_time) > '$now' ORDER BY event_date ASC, start_time ASC");

$my_regs = $conn->query("SELECT r.event_id, r.token, e.title, e.event_date, e.start_time, e.end_time 
                         FROM registrations r JOIN events e ON r.event_id = e.id 
                         WHERE r.user_id = $user_id AND r.is_verified = 1 ORDER BY r.id DESC");

$my_reg_list = [];
$registered_event_ids = [];
while ($row = $my_regs->fetch_assoc()) {
    $my_reg_list[] = $row;
    $registered_event_ids[] = $row['event_id'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>EventHub - User Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="navbar">
    <div>
        <h2 style="display:inline;">EventHub</h2>
        <span class="nav-badge">User Portal</span>
    </div>
    <div>
        <span>Hello, <?= htmlspecialchars($_SESSION['name']) ?></span>
        <?php if($_SESSION['role'] === 'admin'): ?>
            <a href="admin_dashboard.php" class="btn-print">Admin Panel</a>
        <?php endif; ?>
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>
</div>

<div class="container">
    <?= $msg ?>

    <?php if (isset($_SESSION['pending_reg_id'])): ?>
    <div class="card" style="border-left: 5px solid #f59e0b; background: #fffbeb;">
        <div class="card-header">
            <h3 style="color:#92400e;">Verify Your Registration OTP</h3>
            <span class="rule-badge" style="background:#fef3c7; color:#92400e; border-color:#fcd34d;">Step 2: Email Verification</span>
        </div>
        <form method="POST" style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
            <input type="text" name="otp" placeholder="Enter 6-digit OTP sent to your Gmail" maxlength="6" style="max-width:300px; margin:0;" required>
            <button type="submit" name="verify_otp" style="margin:0; background:#16a34a;">Verify & Get Entry Token</button>
        </form>
    </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <h3>Available Campus Events</h3>
            <span class="rule-badge">Rule: Auto-Hides After End Time</span>
        </div>

        <?php if ($active_events->num_rows > 0): ?>
            <div class="event-grid">
                <?php while($ev = $active_events->fetch_assoc()): ?>
                    <?php $is_joined = in_array($ev['id'], $registered_event_ids); ?>
                    <div class="event-card">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                            <span class="pill-active">Active / Open</span>
                            <span style="font-size:12px; color:#64748b; font-weight:600;"><?= $ev['event_date'] ?></span>
                        </div>
                        <h4 style="margin:0 0 8px; color:#0f172a; font-size:17px;"><?= htmlspecialchars($ev['title']) ?></h4>
                        <p style="margin:0 0 14px; font-size:13px; color:#475569;">
                            Time: <strong><?= date("h:i A", strtotime($ev['start_time'])) ?> - <?= date("h:i A", strtotime($ev['end_time'])) ?></strong>
                        </p>
                        <?php if ($is_joined): ?>
                            <button type="button" disabled style="width:100%; background:#dcfce7; color:#166534; cursor:default; margin:0;">Registered & Verified</button>
                        <?php else: ?>
                            <form method="POST" style="margin:0;">
                                <input type="hidden" name="event_id" value="<?= $ev['id'] ?>">
                                <button type="submit" name="register_event" style="width:100%; margin:0;">Register & Send OTP</button>
                            </form>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p style="color:#64748b; margin:0;">No active events right now.</p>
        <?php endif; ?>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>My Confirmed Registrations & Entry Tokens</h3>
            <span class="rule-badge">Rule: OTP-Verified Entry Pass</span>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Entry Token</th>
                    <th>Event Name</th>
                    <th>Date & Time</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($my_reg_list) > 0): ?>
                    <?php foreach($my_reg_list as $m): ?>
                        <tr>
                            <td><span class="token-badge"><?= htmlspecialchars($m['token']) ?></span></td>
                            <td><strong><?= htmlspecialchars($m['title']) ?></strong></td>
                            <td><?= $m['event_date'] ?> (<?= date("h:i A", strtotime($m['start_time'])) ?> - <?= date("h:i A", strtotime($m['end_time'])) ?>)</td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="3">You haven't verified any event yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>