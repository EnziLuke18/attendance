<?php
session_start();
include "db.php";

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student_id = $_POST['student_id'];
    $time_in = $_POST['time_in'];
    $remarks = $_POST['remarks'];
    
    // 1. Get the current date
    $date_today = date('Y-m-d');

    // 2. Fetch the Student Name based on the ID
    // (Your database schema requires 'student_name' to be saved in the attendance table)
    $student_query = "SELECT fullname FROM students WHERE student_id = '$student_id'";
    $student_result = mysqli_query($conn, $student_query);
    
    if ($row = mysqli_fetch_assoc($student_result)) {
        $student_name = $row['fullname'];

        // 3. Insert the attendance record
        // ERROR FIX: We removed 'teacher_id' from this query
        $sql = "INSERT INTO attendance (student_id, student_name, date_today, time_in, remarks) 
                VALUES ('$student_id', '$student_name', '$date_today', '$time_in', '$remarks')";

        if (mysqli_query($conn, $sql)) {
            // Success: Redirect back to the dashboard
            header("Location: dashboard_teacher.php");
            exit();
        } else {
            echo "Error: " . $sql . "<br>" . mysqli_error($conn);
        }

    } else {
        echo "Error: Student not found!";
    }
} else {
    // If someone tries to access this file directly without submitting the form
    header("Location: dashboard_teacher.php");
    exit();
}
?>