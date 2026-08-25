<?php

include "database.php";

$sql = "SELECT * FROM students ORDER BY studentID ASC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registered Students - Iyunga Secondary School</title>

    <link rel="stylesheet" href="reg.css">

</head>

<body>

    <nav class="navbar">

        <div class="logo">
            Iyunga Secondary School
        </div>

        <div class="nav-links">

            <a href="index.html">Home</a>

            <a href="met.html">About Us</a>

            <a href="Academic.html">Academic</a>
<a href="mm.php">Contact Us</a>
            <a href="register.php">Register Student</a>

            <a href="registered.php">Registered Students</a>

        </div>

    </nav>


    <div class="container">

        <h1>Iyunga Secondary School</h1>

        <h2>Registered Students</h2>


        <table>

            <thead>

                <tr>

                    <th>Student ID</th>

                    <th>Full Name</th>

                    <th>Gender</th>

                    <th>Class</th>

                </tr>

            </thead>


            <tbody>

                <?php

                if ($result->num_rows > 0) {

                    while ($row = $result->fetch_assoc()) {

                ?>

                    <tr>

                        <td>
                            <?php echo $row['studentID']; ?>
                        </td>

                        <td>
                            <?php echo $row['Full_name']; ?>
                        </td>

                        <td>
                            <?php echo $row['Gender']; ?>
                        </td>

                        <td>
                            <?php echo $row['Class']; ?>
                        </td>

                    </tr>

                <?php

                    }

                } else {

                ?>

                    <tr>

                        <td colspan="4" style="text-align:center;">
                            No students registered yet.
                        </td>

                    </tr>

                <?php

                }

                ?>

            </tbody>

        </table>

    </div>

</body>

</html>