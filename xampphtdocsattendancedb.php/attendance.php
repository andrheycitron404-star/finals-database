<?php
$conn = mysqli_connect("localhost", "root", "", "attendance_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['submit'])) {
    $student_id = $_POST['student_id'];
    $date = $_POST['attendance_date'];
    $status = $_POST['status'];

    $sql = "INSERT INTO attendance (student_id, attendance_date, status)
            VALUES ('$student_id', '$date', '$status')";

    if (mysqli_query($conn, $sql)) {
        echo "Attendance saved successfully!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<h2>Attendance Form</h2>
<form method="POST">
    Student ID: <input type="text" name="student_id" required><br><br>
    Date: <input type="date" name="attendance_date" required><br><br>
    Status:
    <select name="status">
        <option value="Present">Present</option>
        <option value="Absent">Absent</option>
    </select><br><br>
    <button type="submit" name="submit">Submit</button>
</form>
