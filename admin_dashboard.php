<?php
include 'db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$msg = "";
if (isset($_POST['add_event'])) {
    $title = trim($_POST['title']);
    $date  = $_POST['event_date'];
    $start = $_POST['start_time'];
    $end   = $_POST['end_time'];

    if ($end <= $start) {
        $msg = "<p class='error'>End time must be after start time!</p>";
    } else {
        $stmt = $conn->prepare("INSERT INTO events (title, event_date, start_time, end_time) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $title, $date, $start, $end);
        if ($stmt->execute()) {
            $msg = "<p class='success'>Event added successfully!</p>";
        }
    }
}

$total_events  = $conn->query("SELECT COUNT(*) AS c FROM events")->fetch_assoc()['c'];
$active_events = $conn->query("SELECT COUNT(*) AS c FROM events WHERE CONCAT(event_date, ' ', end_time) >= NOW()")->fetch_assoc()['c'];
$verified_regs = $conn->query("SELECT COUNT(*) AS c FROM registrations WHERE is_verified = 1")->fetch_assoc()['c'];

$events = $conn->query("SELECT * FROM events ORDER BY event_date DESC, start_time DESC");

$filter_event = isset($_GET['event_id']) ? intval($_GET['event_id']) : 0;
$report_sql = "SELECT r.token, r.created_at, u.name, u.email, e.title, e.event_date 
               FROM registrations r
               JOIN users u ON r.user_id = u.id
               JOIN events e ON r.event_id = e.id
               WHERE r.is_verified = 1";
if ($filter_event > 0) {
    $report_sql .= " AND r.event_id = $filter_event";
}
$report_sql .= " ORDER BY r.created_at DESC";
$reports = $conn->query($report_sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - EventHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="navbar no-print">
    <div>
        <h2 style="display:inline;">EventHub</h2>
        <span class="nav-badge">Admin Panel</span>
    </div>
    <div>
        <span>Welcome, <?= htmlspecialchars($_SESSION['name']) ?></span>
        <a href="index.php" class="btn-print">User Portal</a>
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>
</div>

<div class="container">
    <div class="summary-grid no-print">
        <div class="summary-card">
            <span>Total Events</span>
            <h3><?= $total_events ?></h3>
        </div>
        <div class="summary-card accent-green">
            <span>Active / Upcoming Events</span>
            <h3><?= $active_events ?></h3>
        </div>
        <div class="summary-card accent-amber">
            <span>Verified Registrations</span>
            <h3><?= $verified_regs ?></h3>
        </div>
    </div>

    <div class="card no-print">
        <div class="card-header">
            <h3>Add New Event</h3>
            <span class="rule-badge">Rule: Same-Day Start & End Time</span>
        </div>
        <?= $msg ?>
        <form method="POST" class="grid-form">
            <div>
                <label style="font-size:12px; color:#475569; font-weight:600;">Event Title</label>
                <input type="text" name="title" placeholder="Enter Event Title" required>
            </div>
            <div>
                <label style="font-size:12px; color:#475569; font-weight:600;">Event Date</label>
                <input type="date" name="event_date" required>
            </div>
            <div>
                <label style="font-size:12px; color:#475569; font-weight:600;">Start Time</label>
                <input type="time" name="start_time" required>
            </div>
            <div>
                <label style="font-size:12px; color:#475569; font-weight:600;">End Time</label>
                <input type="time" name="end_time" required>
            </div>
            <div>
                <label style="display:block; font-size:12px; visibility:hidden;">Action</label>
                <button type="submit" name="add_event" style="margin:8px 0; width:100%;">Add Event</button>
            </div>
        </form>
    </div>

    <div class="card">
        <div class="header-row">
            <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                <h3 style="margin:0; border:none; padding:0;">Event Registration Report</h3>
                <span class="rule-badge no-print">Rule: OTP-Verified Users Only</span>
            </div>
            <div class="no-print" style="display:flex; align-items:center; gap:8px;">
                <form method="GET" style="display:inline; margin:0;">
                    <select name="event_id" onchange="this.form.submit()" style="width:auto; margin:0; padding:8px 12px;">
                        <option value="0">-- All Events --</option>
                        <?php while($ev = $events->fetch_assoc()): ?>
                            <option value="<?= $ev['id'] ?>" <?= $filter_event == $ev['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($ev['title']) ?> (<?= $ev['event_date'] ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </form>
                <button onclick="window.print()" class="btn-print" style="margin:0;">Print / PDF</button>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Token</th>
                    <th>Participant Name</th>
                    <th>Email</th>
                    <th>Event</th>
                    <th>Event Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($reports->num_rows > 0): ?>
                    <?php while($r = $reports->fetch_assoc()): ?>
                        <tr>
                            <td><span class="token-badge"><?= htmlspecialchars($r['token']) ?></span></td>
                            <td><strong><?= htmlspecialchars($r['name']) ?></strong></td>
                            <td><?= htmlspecialchars($r['email']) ?></td>
                            <td><?= htmlspecialchars($r['title']) ?></td>
                            <td><?= $r['event_date'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5">No verified registrations found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>