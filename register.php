<?php
include "database.php";

$message = "";

if (isset($_POST['register'])) {

    $full_name = $_POST['Full_name'];
    $gender = $_POST['Gender'];
    $class = $_POST['Class'];

    $sql = "INSERT INTO students (Full_name, Gender, Class)
            VALUES ('$full_name', '$gender', '$class')";

    if ($conn->query($sql) === TRUE) {
        $message = "Student registered successfully!";
    } else {
        $message = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Registration - Iyunga Secondary School</title>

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

        <h2>Student Registration Form</h2>


        <?php if ($message != "") { ?>

            <p style="text-align:center; color:green; font-weight:bold;">
                <?php echo $message; ?>
            </p>

        <?php } ?>


        <form method="POST">

            <label for="fullname">
                Full Name
            </label>

            <input
                type="text"
                id="fullname"
                name="Full_name"
                placeholder="Enter student's full name"
                required
            >


            <label for="gender">
                Gender
            </label>

            <select
                id="gender"
                name="Gender"
                required
            >

                <option value="">
                    Select Gender
                </option>

                <option value="Male">
                    Male
                </option>

                <option value="Female">
                    Female
                </option>

            </select>


            <label for="class">
                Class
            </label>

            <select
                id="class"
                name="Class"
                required
            >

                <option value="">
                    Select Class
                </option>

                <option value="Form one">
                    Form one
                </option>

                <option value="Form two">
                    Form two
                </option>

                <option value="Form three">
                    Form three
                </option>

                <option value="Form four">
                    Form four
                </option>

            </select>


            <button type="submit" name="register">
                Register Student
            </button>

        </form>

    </div>

</body>

</html>