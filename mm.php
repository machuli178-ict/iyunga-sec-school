<?php

include "database.php";

$success = "";
$error = "";

if (isset($_POST['submit_message'])) {

    $email = $_POST['email'];
    $message = $_POST['message'];
    $visit_status = $_POST['visit_status'];
    $service_opinion = $_POST['service_opinion'];

    $sql = "INSERT INTO contact_messages
            (email, message, visit_status, service_opinion)
            VALUES (?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "ssss",
        $email,
        $message,
        $visit_status,
        $service_opinion
    );

    if ($stmt->execute()) {
        $success = "Your message has been sent successfully!";
    } else {
        $error = "Sorry, your message could not be sent.";
    }

    $stmt->close();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Contact Us - Iyunga Secondary School</title>

<link rel="icon" href="logo.png">

<link rel="stylesheet" href="method.css">

</head>

<body>

<header class="school-header">

    <img
        src="logo.png"
        alt="Iyunga Secondary School Logo"
        class="school-logo"
    >

    <div class="school-title">

        <h2>Iyunga Secondary School</h2>

        <p>Discipline • Knowledge • Excellence</p>

    </div>

</header>

<h1>

<marquee>

Welcome to Iyunga Secondary School — Where Education Meets Discipline, Innovation, Talent and Excellence to Shape Responsible Leaders of Tomorrow

</marquee>

</h1>

<div class="navbar">

    <a href="index.html">Home</a>

    <a href="met.html">About Us</a>

    <a href="mm.php">Contact Us</a>

    <a href="Academic.html">Academic</a>

    <a href="registered.php" class="view-button">
        View Registered Students
    </a>

    <a href="register.php" class="view-button">
        Register New Student
    </a>

</div>

<button id="darkModeBtn">🌙 Dark Mode</button>

<div style="text-align:center; margin-top:30px;">

<img
    width="80%"
    height="400"
    src="yes.png"
    alt="Iyunga Sec School"
    style="object-fit:cover; border-radius:15px;"
>

</div>

<h2>Please Fill the Form Below</h2>

<?php if ($success != "") { ?>

<p style="color:green; text-align:center; font-weight:bold;">
    <?php echo $success; ?>
</p>

<?php } ?>

<?php if ($error != "") { ?>

<p style="color:red; text-align:center; font-weight:bold;">
    <?php echo $error; ?>
</p>

<?php } ?>

<form action="mm.php" method="POST">

<input
    type="email"
    name="email"
    placeholder="Your email"
    required
>

<br>

<textarea
    name="message"
    placeholder="Your message"
    rows="6"
    required
></textarea>

<br>

<input
    type="radio"
    id="visited"
    name="visit_status"
    value="I have visited Iyunga Sec School"
    required
>

<label for="visited">
    I have visited Iyunga Sec School
</label>

<br>

<input
    type="radio"
    id="not_visited"
    name="visit_status"
    value="I have never visited Iyunga Sec School"
>

<label for="not_visited">
    I have never visited Iyunga Sec School
</label>

<br>

<h4>Do you like our services?</h4>

<label>

<input
    type="radio"
    name="service_opinion"
    value="YES"
    required
>

YES

</label>

<label>

<input
    type="radio"
    name="service_opinion"
    value="NO"
>

NO

</label>

<label>

<input
    type="radio"
    name="service_opinion"
    value="Undecided"
>

Undecided

</label>

<br><br>

<button
    type="submit"
    name="submit_message"
>
    Submit Message
</button>

</form>

<br>

<footer>

&copy; Copyright reserved to Iyunga Sec School

</footer>

<script>

window.addEventListener("load", function () {

    console.log("Iyunga Secondary School website loaded successfully!");

    const title = document.querySelector("h1");

    if (title) {

        title.style.opacity = "0";
        title.style.transform = "translateY(-30px)";

        setTimeout(() => {

            title.style.transition = "all 1s ease";
            title.style.opacity = "1";
            title.style.transform = "translateY(0)";

        }, 200);

    }

});

const footer = document.querySelector("footer");

if (footer) {

    const year = new Date().getFullYear();

    footer.innerHTML =
        `&copy; ${year} Iyunga Secondary School. All rights reserved.`;

}

const links = document.querySelectorAll("a");

links.forEach(function (link) {

    if (link.href === window.location.href) {

        link.classList.add("active-link");

    }

});

links.forEach(function (link) {

    link.addEventListener("click", function () {

        link.style.transform = "scale(0.95)";

        setTimeout(() => {

            link.style.transform = "scale(1)";

        }, 150);

    });

});

const topButton = document.createElement("button");

topButton.innerHTML = "↑";

topButton.id = "topButton";

topButton.title = "Back to top";

document.body.appendChild(topButton);

topButton.addEventListener("click", function () {

    window.scrollTo({

        top: 0,
        behavior: "smooth"

    });

});

window.addEventListener("scroll", function () {

    if (window.scrollY > 300) {

        topButton.style.display = "block";

    } else {

        topButton.style.display = "none";

    }

});

const darkModeBtn =
    document.getElementById("darkModeBtn");

if (darkModeBtn) {

    darkModeBtn.addEventListener("click", function () {

        document.body.classList.toggle("dark-mode");

        if (
            document.body.classList.contains("dark-mode")
        ) {

            darkModeBtn.innerHTML = "☀️ Light Mode";

        } else {

            darkModeBtn.innerHTML = "🌙 Dark Mode";

        }

    });

}

</script>

</body>

</html>