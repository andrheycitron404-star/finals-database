<?php include "db.php"; ?>

<h2>Attendance Report</h2>

<table border="1" cellpadding="5">
<tr>
    <th>Student Name</th>
    <th>Date</th>
    <th>Status</th>
</tr>

<?php
$sql = "SELECT students.full_name, attendance.attendance_date, attendance.status
        FROM attendance
        JOIN students ON attendance.student_id = students.student_id";

$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>{$row['full_name']}</td>
            <td>{$row['attendance_date']}</td>
            <td>{$row['status']}</td>
          </tr>";
}
?>
</table>
