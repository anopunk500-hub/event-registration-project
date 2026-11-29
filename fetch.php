<?php
$conn = new mysqli("localhost", "root", "", "event_db");

$result = $conn->query("SELECT name, email, event_name FROM registrations ORDER BY id DESC");

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['name']}</td>
                <td>{$row['email']}</td>
                <td><span class='badge'>{$row['event_name']}</span></td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='3' style='text-align:center; color:#94a3b8;'>No participants yet</td></tr>";
}

$conn->close();
?>