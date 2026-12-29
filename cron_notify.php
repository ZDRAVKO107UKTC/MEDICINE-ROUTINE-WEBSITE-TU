<?php
// cron_notify.php: run every few minutes, for example */5 * * * * php cron_notify.php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';

// Лекарства, които трябва да се вземат в следващите 5 минути и за които още няма напомняне
$due = $conn->execute_query(
    "SELECT mr.id, mr.medicine_name, mr.scheduled_at, u.email
     FROM medicine_routines mr
     JOIN users u ON mr.user_id = u.id
     WHERE mr.scheduled_at BETWEEN ? AND ? AND mr.is_taken = 0
       AND (mr.notified IS NULL OR mr.notified = 0)",
    [date('Y-m-d H:i:s'), date('Y-m-d H:i:s', strtotime('+5 minutes'))]
);

foreach ($due as $row) {
    $time = date('H:i', strtotime($row['scheduled_at']));
    $medicine = htmlspecialchars($row['medicine_name']);
    $body = "
        Здравейте,<br><br>
        Напомняме ви, че в <strong>$time</strong> трябва да вземете вашето лекарство:
        <strong>$medicine</strong>.<br><br>
        Поздрави,<br>Вашето приложение за лекарства.
    ";

    if (send_mail($row['email'], 'Kратко напомняне за лекарство', $body)) {
        $conn->execute_query("UPDATE medicine_routines SET notified = 1 WHERE id = ?", [$row['id']]);
    }
}
?>
