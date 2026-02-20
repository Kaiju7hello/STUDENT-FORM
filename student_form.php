<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "babbage_student";

$conn = new mysqli(hostname: $host, username: $user, password: $pass, database: $db);

if ($conn->connect_error) {
    die("<div class='error'>Connection failed: " . $conn->connect_error . "</div>");
}

$nextSID = 1;
$result = $conn->query("SELECT MAX(student_ID) AS student_ID FROM student_data");
if ($result && $row = $result->fetch_assoc()) {
    $nextSID = $row['student_ID'] + 1;
}

?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="student_form1.css">
    <title>Student Registration Form</title>

    <style>
        #SID {
            border: none;
            pointer-events: none;
            margin: 0.3vw 4vw 1vw 0vw;
            width: 91%;
            height: 4.5vh;
            display: inline-block;
            border-bottom: 1px solid black;
        }

        #Fname {
            height: 4.5vh;
            width: 80%;
            margin: 0.3vw 4vw 1vw 0vw;
            border: none;
            padding-left: 10px;
            display: inline-block;
            border-bottom: 1px solid black;
        }

        #Lname {
            height: 4.5vh;
            width: 80%;
            margin: 0.3vw 4vw 1vw 0vw;
            border: none;
            padding-left: 10px;
            display: inline-block;
            border-bottom: 1px solid black;
        }

        #Age {
            height: 4.5vh;
            width: 80%;
            margin: 0.3vw 4vw 1vw 0vw;
            border: none;
            padding-left: 10px;
            display: inline-block;
            border-bottom: 1px solid black;
        }

        #Address {
            height: 4.5vh;
            width: 91%;
            margin: 0.3vw 4vw 1vw 0vw;
            border: none;
            padding-left: 10px;
            display: inline-block;
            border-bottom: 1px solid black;
        }

        #Email_Number {
            height: 4.5vh;
            width: 91%;
            margin: 0.3vw 4vw 1vw 0vw;
            border: none;
            padding-left: 10px;
            display: inline-block;
            border-bottom: 1px solid black;
        }

        #update {
            margin: 0.3vw 1vw 1vw 0vw;
            padding: 9px 20px;
            background: #f4f4f4;
            border: 1px solid #ccc;
            border-radius: 23px;
            font-size: 0.8rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        #reset {
            margin: 0.3vw 0vw 1vw 0vw;
            padding: 9px 20px;
            background: #f4f4f4;
            border: 1px solid #ccc;
            border-radius: 23px;
            font-size: 0.8rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        #register {
            background: linear-gradient(to right, #787676, #000000);
            background-size: 200% auto;
            /* makes gradient "slide" */
            background-position: left center;
            color: white;
            border: none;
            padding: 9px 20px;
            border-radius: 23px;
            font-size: 0.8rem;
            cursor: pointer;
            transition: background-position 0.5s ease, transform 0.3s ease;
            margin: 0.3vw 0vw 1vw 25vw;
        }

        .search-box {
            background-color: rgb(16, 144, 16);
            width: 100%;
            padding: 10px 0px 10px 0px;
            overflow-x: hidden;
            border-top: 1px solid rgba(12, 65, 12, 1);
        }

        #searchInput {
            width: 100%;
            max-width: 400px;
            padding: 12px 20px;
            border: 1px solid #ccc;
            border-radius: 25px;
            font-size: 16px;
            outline: none;
            transition: all 0.3s ease;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        #searchInput::placeholder {
            color: #aaa;
            transition: color 0.3s;
        }

        #searchInput:focus {
            border-color: #007bff;
            /* Blue border on focus */
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
        }

        #searchInput:focus::placeholder {
            color: #ccc;
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- LEFT BOX -->
        <div id="box1">
            <h1>STUDENT FORM</h1>
            <h3>LAGRO HIGH SCHOOL</h3>
        </div>

        <!-- RIGHT BOX -->
        <div id="box2">
            <center>
                <h1>Hello! Please fill out this form carefully to complete your student registration.</h1>
                <div class="form-container">
                    <form action="insert.php" method="post">
                        <table>
                            <tr>
                                <td><label for="SID">Student ID Number: </label></td>
                            </tr>
                            <tr>
                                <td colspan="2"><input type="number" id="SID" name="SID" value="<?php echo $nextSID; ?>"
                                        readonly></td>
                            </tr>

                            <tr>
                                <td><label for="Fname">First name: </label></td>
                                <td><label for="Lname">Last name: </label></td>
                            </tr>
                            <tr>
                                <td><input type="text" id="Fname" name="Fname" placeholder="First name" required></td>
                                <td><input type="text" id="Lname" name="Lname" placeholder="Last name" required></td>
                            </tr>
                            <tr>
                                <td><label for="Age">Age:</label></td>
                            </tr>
                            <tr>
                                <td><input type="number" id="Age" name="Age" placeholder="Age" required></td>
                            </tr>
                            <tr>
                                <td><label for="Address">Address:</label></td>
                            </tr>
                            <tr>
                                <td colspan="2"><input type="text" id="Address" name="Address" placeholder="Address"
                                        required>
                                </td>
                            </tr>
                            <tr>
                                <td><label for="Email_Number">Email/Number</label></td>
                            </tr>
                            <tr>
                                <td><input type="text" id="Email_Number" name="Email_Number" placeholder="Email/Number"
                                        required></td>
                            </tr>
                        </table>
                        <input type="submit" id="update" name="update" value="Update">
                        <input type="reset" id="reset">
                        <input type="submit" id="register" name="register" value="Register">

                    </form>
                </div>
        </div>
    </div>

    <hr>

    <table id="student-table">
        <thead>
            <tr>
                <th colspan="6">
                    <div class="header-bar">
                        <h2> Student Records</h2>

                        <div class="search-container">
                            <input type="text" id="searchInput" placeholder="🔍 Search students...">
                            <select id="searchFilter">
                                <option value="all">All Columns</option>
                                <option value="0">Student ID</option>
                                <option value="1">First Name</option>
                                <option value="2">Last Name</option>
                                <option value="3">Age</option>
                                <option value="4">Address</option>
                                <option value="5">Email/Number</option>
                            </select>
                        </div>
                </th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th>Student ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Age</th>
                <th>Address</th>
                <th>Email/Number</th>
            </tr>
        </tbody>
        </center>
        <tbody id="students-tbody">
            <!-- JavaScript will populate rows here -->
        </tbody>

        <tbody id='itemList'>
            <?php
            $sql = "SELECT * FROM student_data";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                        <td>{$row['Student_ID']}</td>
                        <td>{$row['Firstname']}</td>
                        <td>{$row['Lastname']}</td>
                        <td>{$row['Age']}</td>
                        <td>{$row['Address']}</td>
                        <td>{$row['Email_Number']}</td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='6'>No records found</td></tr>";
            }
            ?>
        </tbody>
    </table>


    <script>
        fetch('fetch_student_form.php')
            .then(response => response.json())
            .then(data => {
                const tbody = document.querySelector("table tbody");
                tbody.innerHTML = "";

                data.forEach(student => {
                    const row = document.createElement("tr");
                    row.innerHTML = `
          <td>${student.student_ID}</td>
          <td>${student.Firstname}</td>
          <td>${student.Lastname}</td>
          <td>${student.Age}</td>
          <td>${student.Address}</td>
          <td>${student.Email_Number}</td>
        `;
                    tbody.appendChild(row);
                });
            })
            .catch(error => console.error("Error Fetching Data:", error));

        document.addEventListener("DOMContentLoaded", function () {
            // Add click event listeners to each row
            const rows = document.querySelectorAll("table tbody tr");

            rows.forEach((row) => {
                row.addEventListener("click", function () {
                    const cells = row.querySelectorAll("td");

                    // Fill the form
                    if (cells.length === 6) {
                        document.getElementById("SID").value = cells[0].textContent;
                        document.getElementById("Fname").value = cells[1].textContent;
                        document.getElementById("Lname").value = cells[2].textContent;
                        document.getElementById("Age").value = cells[3].textContent;
                        document.getElementById("Address").value = cells[4].textContent;
                        document.getElementById("Email_Number").value = cells[5].textContent;
                    }
                    // Scroll to form smoothly
                    //  document.getElementById("student-form").scrollIntoView({ behavior: "smooth" });
                });
            });
        });
    </script>
</body>

</html>