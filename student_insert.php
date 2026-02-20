<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'practical_bbg';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection Failed:" . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $lrn_id = $_POST["lrn_id"];
    $l_name = strtoupper(trim($_POST["l_name"]));
    $f_name = strtoupper(trim($_POST["f_name"]));
    $m_name = strtoupper(trim($_POST["m_name"]));
    $suffix_name = $_POST["suffix_name"];
    $gender = $_POST["gender"];
    $b_date = $_POST["b_date"];
    $age = $_POST["age"];
    $b_place = $_POST["b_place"];
    $religion = $_POST["religion"];
    $address = $_POST["address"];
    $father_name = strtoupper(trim($_POST["father_name"]));
    $f_occupation = $_POST["f_occupation"];
    $mother_name = strtoupper(trim($_POST["mother_name"]));
    $m_occupation = $_POST["m_occupation"];
    $guardian = strtoupper(trim($_POST["guardian"]));
    $contact_num = $_POST["contact_num"];
    $school_last_attend = strtoupper(trim($_POST["school_last_attend"]));
    $school_type = $_POST["school_type"];
    $year_grad = $_POST["year_grad"];
    $gen_ave = $_POST["gen_ave"];

    if (isset($_POST['register'])) {
        $sql = "INSERT INTO student_info (`lrn_id`,`l_name`,`f_name`,`m_name`,`suffix_name`,`gender`,`b_date`,`age`,`b_place`,`religion`,`address`,`father_name`,`f_occupation`,`mother_name`,`m_occupation`,`guardian`,`contact_num`,`school_last_attend`,`school_type`,`year_grad`,`gen_ave`)
            VALUES('$lrn_id','$l_name','$f_name','$m_name','$suffix_name','$gender','$b_date','$age','$b_place','$religion','$address','$father_name','$f_occupation','$mother_name','$m_occupation','$guardian','$contact_num','$school_last_attend','$school_type','$year_grad','$gen_ave')";

        if ($conn->query($sql) === TRUE) {
            echo "<script> alert('You registered successfully!'); window.location.href='student_info.php'; </script>";
            exit();
        } else {
            echo "<script> alert('Invalid! Please click the update!'); window.location.href='student_info.php'; </script>";
            exit();
        }


    }

    if (isset($_POST['update'])) {
        $sql = "UPDATE student_info SET
        l_name = '$l_name',
        f_name = '$f_name',
        m_name = '$m_name',
        suffix_name = '$suffix_name',
        gender = '$gender',
        b_date = '$b_date',
        age = '$age',
        b_place = '$b_place',
        religion = '$religion',
        `address` = '$address',
        father_name = '$father_name',
        f_occupation = '$f_occupation',
        mother_name = '$mother_name',
        m_occupation = '$m_occupation',
        guardian = '$guardian',
        contact_num = '$contact_num',
        school_last_attend = '$school_last_attend',
        school_type = '$school_type',
        year_grad = '$year_grad',
        gen_ave = '$gen_ave'
        
    WHERE lrn_id = '$lrn_id'";

        if ($conn->query($sql) === TRUE) {
            if ($conn->affected_rows > 0) {
                echo "<script>alert('Student record updated successfully'); window.location.href='student_info.php';</script>";
            } else {
                echo "<script>alert('No record updated — check if LRN exists.'); window.location.href='student_info.php';</script>";
            }
        } else {
            echo "Error updating record: " . $conn->error;
        }
        exit();
    }


    };


?>