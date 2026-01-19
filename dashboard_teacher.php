<?php
session_start();

// 1. Security Check: Ensure user is logged in and is a teacher
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header("Location: login.html");
    exit();
}

include "db.php";

$teacher_id = $_SESSION['user_id'];

// 2. Fetch all students for the dropdown menu
$students = mysqli_query($conn, "SELECT * FROM students");

// 3. Fetch attendance records
// FIX APPLIED: Removed "WHERE a.teacher_id = ..." because that column does not exist.
$query = "SELECT a.*, s.fullname 
          FROM attendance a 
          JOIN students s ON a.student_id = s.student_id 
          ORDER BY a.date_today DESC, a.time_in DESC";

$attendance = mysqli_query($conn, $query);

// Optional: Check for SQL errors
if (!$attendance) {
    die("Error fetching attendance: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Teacher Attendance Dashboard</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Basic styling to make the table readable */
        body { font-family: sans-serif; padding: 20px; }
        .container { max-width: 1000px; margin: 0 auto; }
        .navbar { margin-bottom: 20px; padding: 10px; background-color: #f4f4f4; border-bottom: 1px solid #ddd; }
        .nav-right { float: right; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>

<div class="navbar">
    <span>Welcome, Teacher!</span>
    <div class="nav-right">
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">

    <h2>Teacher Attendance Dashboard</h2>

    <h3>Attendance Records</h3>

    <table>
        <thead>
            <tr>
                <th>Student</th>
                <th>Date</th>
                <th>Time In</th>
                <th>Time Out</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if (mysqli_num_rows($attendance) > 0) {
                while ($row = mysqli_fetch_assoc($attendance)) { 
            ?>
            <tr>
                <td><?= htmlspecialchars($row['fullname']); ?></td>
                <td><?= htmlspecialchars($row['date_today']); ?></td>
                <td><?= htmlspecialchars($row['time_in']); ?></td>
                <td><?= htmlspecialchars($row['time_out'] ?? '---'); ?></td>
                <td><?= htmlspecialchars($row['remarks']); ?></td>
                <td>
                    <a href="attendance_timeout.php?id=<?= $row['attendance_id']; ?>">Timeout</a> |
                    <a href="attendance_update.php?id=<?= $row['attendance_id']; ?>">Update</a> |
                    <a href="attendance_delete.php?id=<?= $row['attendance_id']; ?>" 
                       onclick="return confirm('Are you sure you want to delete this record?');">Delete</a>
                </td>
            </tr>
            <?php 
                } 
            } else {
                echo "<tr><td colspan='6' style='text-align:center;'>No attendance records found.</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <hr>

    <h3>Mark Attendance</h3>

    <form action="attendance_mark.php" method="POST">
        <label>Student:</label>
        <select name="student_id" required>
            <option value="">-- Select Student --</option>
            <?php 
            // Reset the pointer isn't strictly necessary here if $students wasn't looped before, 
            // but good practice if you reuse the result set.
            if (mysqli_num_rows($students) > 0) {
                while ($s = mysqli_fetch_assoc($students)) { 
            ?>
                <option value="<?= $s['student_id']; ?>">
                    <?= htmlspecialchars($s['fullname']); ?>
                </option>
            <?php 
                } 
            }
            ?>
        </select>

        <label>Time In:</label>
        <input type="time" name="time_in" required>

        <label>Status:</label>
        <select name="remarks" required>
            <option value="">-- Select Status --</option>
            <option value="Present">Present</option>
            <option value="Late">Late</option>
            <option value="Absent">Absent</option>
        </select>

        <button type="submit">Save Record</button>
    </form>

    <hr>

    <h3>Add Student</h3>

    <form action="student_add.php" method="POST">
        <input type="text" name="fullname" placeholder="Full Name" required>
        <input type="text" name="student_number" placeholder="Student Number">
        <input type="text" name="course" placeholder="Course">
        <input type="text" name="year_level" placeholder="Year Level">
        <button type="submit">Add Student</button>
    </form>

</div>

</body>
</html>