<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'practical_bbg';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Information</title>
    <link rel="stylesheet" href="student_info.css">
</head>
<body>

    <div id="header">
        <h1>STUDENT INFORMATION</h1>
    </div>

    <form action="student_insert.php" method="post">
        <h2>Student Data</h2>

        LRN: <input type="number" name="lrn_id" id="lrn_id" required>
        Last Name: <input type="text" name="l_name" id="l_name" required pattern="[A-Z]+" oninput="this.value=this.value.toUpperCase()">
        First Name: <input type="text" name="f_name" id="f_name" required pattern="[A-Z]+" oninput="this.value=this.value.toUpperCase()">
        Middle Name: <input type="text" name="m_name" id="m_name" required pattern="[A-Z]+" oninput="this.value=this.value.toUpperCase()">
        Suffix: 
        <select name="suffix_name" id="suffix_name" required>
            <option value="none">none</option>
            <option value="JR">JR</option>
            <option value="SR">SR</option>
            <option value="II">II</option>
            <option value="III">III</option>
        </select>

        Gender:
        <select name="gender" id="gender" required>
            <option value="male">male</option>
            <option value="female">female</option>
        </select>

        Birth Date: <input type="date" name="b_date" id="b_date">
        Age: <input type="number" name="age" id="age" required min="2" max="150">
        Birth Place: <input type="text" name="b_place" id="b_place" required>
        Religion: <input type="text" name="religion" id="religion" required>
        Address: <input type="text" name="address" id="address" required>

        Father Name: <input type="text" name="father_name" id="father_name" required pattern="[A-Z]+" oninput="this.value=this.value.toUpperCase()">
        Occupation: <input type="text" name="f_occupation" id="f_occupation" required>

        Mother Name: <input type="text" name="mother_name" id="mother_name" required pattern="[A-Z]+" oninput="this.value=this.value.toUpperCase()">
        Occupation: <input type="text" name="m_occupation" id="m_occupation" required>

        Guardian: <input type="text" name="guardian" id="guardian" required pattern="[A-Z]+" oninput="this.value=this.value.toUpperCase()">
        Contact Number: <input type="number" name="contact_num" id="contact_num" required pattern="[0-9]{11}">
        Previous School: <input type="text" name="school_last_attend" id="school_last_attend" required oninput="this.value=this.value.toUpperCase()">

        School Type:
        <select name="school_type" id="school_type" required>
            <option value="">Select School Type</option>
            <option value="public">Public</option>
            <option value="private">Private</option>
        </select>

        Year Graduate: <input type="number" name="year_grad" id="year_grad" required>
        General Average: <input type="number" name="gen_ave" id="gen_ave" required>

        <input type="submit" value="Register" name="register">
        <input type="submit" value="Update" name="update">
    </form>

    <div class="dTable">
        <table >
            <thead>
                <tr>
                    <td>LRN</td>
                    <td>Last Name</td>
                    <td>First Name</td>
                    <td>Middle Name</td>
                    <td>Suffix</td>
                    <td>Gender</td>
                    <td>Birth Date</td>
                    <td>Age</td>
                    <td>Birth Place</td>
                    <td>Religion</td>
                    <td>Address</td>
                    <td>Father Name</td>
                    <td>Father Occupation</td>
                    <td>Mother Name</td>
                    <td>Mother Occupation</td>
                    <td>Guardian</td>
                    <td>Contact #</td>
                    <td>Previous School</td>
                    <td>School Type</td>
                    <td>Year Graduate</td>
                    <td>General Average</td>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM student_info";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                            <td>{$row['lrn_id']}</td>
                            <td>{$row['l_name']}</td>
                            <td>{$row['f_name']}</td>
                            <td>{$row['m_name']}</td>
                            <td>{$row['suffix_name']}</td>
                            <td>{$row['gender']}</td>
                            <td>{$row['b_date']}</td>
                            <td>{$row['age']}</td>
                            <td>{$row['b_place']}</td>
                            <td>{$row['religion']}</td>
                            <td>{$row['address']}</td>
                            <td>{$row['father_name']}</td>
                            <td>{$row['f_occupation']}</td>
                            <td>{$row['mother_name']}</td>
                            <td>{$row['m_occupation']}</td>
                            <td>{$row['guardian']}</td>
                            <td>{$row['contact_num']}</td>
                            <td>{$row['school_last_attend']}</td>
                            <td>{$row['school_type']}</td>
                            <td>{$row['year_grad']}</td>
                            <td>{$row['gen_ave']}</td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='21'>NO RECORDS FOUND</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const rows = document.querySelectorAll("table tbody tr");

            rows.forEach(row => {
                row.addEventListener("click", function() {
                    const cells = this.querySelectorAll("td");

                    document.getElementById("lrn_id").value = cells[0].textContent.trim();
                    document.getElementById("l_name").value = cells[1].textContent.trim();
                    document.getElementById("f_name").value = cells[2].textContent.trim();
                    document.getElementById("m_name").value = cells[3].textContent.trim();
                    document.getElementById("suffix_name").value = cells[4].textContent.trim();
                    document.getElementById("gender").value = cells[5].textContent.trim();
                    document.getElementById("b_date").value = cells[6].textContent.trim();
                    document.getElementById("age").value = cells[7].textContent.trim();
                    document.getElementById("b_place").value = cells[8].textContent.trim();
                    document.getElementById("religion").value = cells[9].textContent.trim();
                    document.getElementById("address").value = cells[10].textContent.trim();
                    document.getElementById("father_name").value = cells[11].textContent.trim();
                    document.getElementById("f_occupation").value = cells[12].textContent.trim();
                    document.getElementById("mother_name").value = cells[13].textContent.trim();
                    document.getElementById("m_occupation").value = cells[14].textContent.trim();
                    document.getElementById("guardian").value = cells[15].textContent.trim();
                    document.getElementById("contact_num").value = cells[16].textContent.trim();
                    document.getElementById("school_last_attend").value = cells[17].textContent.trim();
                    document.getElementById("school_type").value = cells[18].textContent.trim();
                    document.getElementById("year_grad").value = cells[19].textContent.trim();
                    document.getElementById("gen_ave").value = cells[20].textContent.trim();
                });
            });
        });
    </script>

</body>
</html>
