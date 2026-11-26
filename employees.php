<?php
// Connect to MySQL
$servername = "localhost";
$username = "root";
$password = "";
$database = "employee_db";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";
$message_color = "green";

// When form is submitted
if (isset($_POST['submit'])) {

    $emp_id = $_POST['emp_id'];
    $emp_name = $_POST['emp_name'];
    $designation = $_POST['designation'];
    $salary = $_POST['salary'];

    // Check whether Employee ID already exists
    $check = $conn->prepare(
        "SELECT emp_id FROM employees WHERE emp_id = ?"
    );

    $check->bind_param("i", $emp_id);
    $check->execute();

    $result = $check->get_result();

    if ($result->num_rows > 0) {

        $message = "❌ Employee ID already exists!";
        $message_color = "red";

    } else {

        // Insert employee details
        $stmt = $conn->prepare(
            "INSERT INTO employees
            (emp_id, emp_name, designation, salary)
            VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "issd",
            $emp_id,
            $emp_name,
            $designation,
            $salary
        );

        if ($stmt->execute()) {
            $message = "✅ Employee added successfully! Employee ID: " .
                       htmlspecialchars($emp_id);
            $message_color = "green";
        } else {
            $message = "❌ Error: " . htmlspecialchars($stmt->error);
            $message_color = "red";
        }

        $stmt->close();
    }

    $check->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Employee Information</title>
</head>
<body>

<h2 align="center">EMPLOYEE INFORMATION</h2>

<?php
if ($message != "") {
    echo "<p style='color:$message_color; text-align:center;'>
          <b>$message</b></p>";
}
?>

<form method="post" action="">
<table border="1" align="center" cellpadding="5" cellspacing="0" width="40%">

    <tr>
        <td>Employee ID:</td>
        <td><input type="number" name="emp_id"  style="width:98%;" required></td>
    </tr>

    <tr>
        <td>Employee Name:</td>
        <td><input type="text" name="emp_name" style="width:98%;" required></td>
    </tr>

    <tr>
        <td>Designation:</td>
        <td><input type="text" name="designation" style="width:98%;" required></td>
    </tr>

    <tr>
        <td>Salary:</td>
        <td><input type="number" step="0.01" name="salary" style="width:98%;" required></td>
    </tr>

    <tr>
        <td colspan="2" align="center">
            <input type="submit" name="submit"
                   value="Add Employee">
        </td>
    </tr>

</table>
</form>

<br><hr><br>

<h3 align="center">All Employee Details</h3>

<table border="1" align="center" cellpadding="5" cellspacing="0" width="50%">

<tr style="background-color:lightgray;">
    <th style="width:10%;">Employee ID</th>
    <th style="width:45%;">Name</th>
    <th style="width:20%;">Designation</th>
    <th style="width:25%;">Salary</th>
</tr>

<?php

$result = $conn->query(
    "SELECT * FROM employees ORDER BY emp_id"
);

if ($result && $result->num_rows > 0) {

    while ($row = $result->fetch_assoc()) {

        echo "<tr>
            <td>" . htmlspecialchars($row['emp_id']) . "</td>
            <td>" . htmlspecialchars($row['emp_name']) . "</td>
            <td>" . htmlspecialchars($row['designation']) . "</td>
            <td>" . htmlspecialchars($row['salary']) . "</td>
        </tr>";
    }

} else {

    echo "<tr>
        <td colspan='4' align='center'>
        No employees found
        </td>
    </tr>";
}

$conn->close();

?>

</table>

</body>
</html>
