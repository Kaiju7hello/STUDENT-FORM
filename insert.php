<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

    $host = "localhost";
    $user = "root";
    $pass = "";
    $db = "babbage_student";

$conn = new mysqli(hostname: $host, username: $user, password: $pass, database: $db);


if ($conn->connect_error) {
    die("Connection failed " . $conn->connect_error);
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sid = $_POST["SID"];
    $fname = $_POST["Fname"];
    $lname = $_POST["Lname"];
    $age = $_POST["Age"];
    $address = $_POST["Address"];
    $email_number = $_POST["Email_Number"];


    if (isset($_POST['register'])) {

        $sql = "INSERT INTO student_data (student_ID, Firstname, Lastname, Age, Address, Email_Number)
        VALUES ('$sid', '$fname', '$lname', '$age', '$address', '$email_number')";

        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Student registered successfully!'); window.location.href='student_form.php';</script>";
            exit();
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }


    if(isset($_POST['update'])) {
        $sql = "UPDATE student_data
        SET Firstname='$fname', Lastname='$lname', Age='$age', Address='$address', Email_Number='$email_number'
        WHERE student_ID='$sid'";

        if ($conn->query(query: $sql) === TRUE) {
            echo "<script>alert('Student updated successfully!'); window.location.href='student_form.php'</script>";
            exit();
        } else {
            echo "Error". $sql . "<br>" . $conn->error;
        }
    }
}



$conn->close();
?>