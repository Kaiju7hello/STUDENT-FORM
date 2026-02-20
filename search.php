<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <div class="col-md-7">
        <div class="input-group mb-3">
        <form action="search.php" method="POST">
            <input type="text" name="search" value="<?php if (isset($_GET['search'])) {
                echo htmlspecialchars($_GET['search']);
            } ?>" placeholder="Search…" />
            <input type="submit" value="Search" />
        </form>
            </div>

    </div>

    <div class="col-md-12">
        <div class="card mt-4">
            <div class="card-body">
                <table class="table table-bordered" border=1>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Age</th>
                            <th>Email/Number</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $con = mysqli_connect("localhost", "root", "", "babbage_student");

                        if (isset($_POST['search'])) {
                            $filtervalues = $_POST['search'];
                            $query = "SELECT * FROM student_data 
              WHERE CONCAT(Firstname, Lastname, Age) LIKE '%$filtervalues%' ";
                            $query_run = mysqli_query($con, $query);

                            if (mysqli_num_rows($query_run) > 0) {
                                while ($items = mysqli_fetch_assoc($query_run)) {
                                    ?>
                                    <tr>
                                        <td><?= $items['SID']; ?></td>
                                        <td><?= $items['Firstname']; ?></td>
                                        <td><?= $items['Lastname']; ?></td>
                                        <td><?= $items['Age']; ?></td>
                                        <td><?= $items['Email_Number']; ?></td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="5">No Record Found</td>
                                </tr>
                                <?php
                            }
                        }
                        ?>
                        
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</body>

</html>