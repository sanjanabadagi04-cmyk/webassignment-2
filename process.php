
<!DOCTYPE html>
<html>
<head>
    <title>Registration Details</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>Registration Details</h1>

    <?php

    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $gender = $_POST["gender"];
    $course = $_POST["course"];
    $address = $_POST["address"];

    if (isset($_POST["hobbies"])) {
        $hobbies = implode(", ", $_POST["hobbies"]);
    } else {
        $hobbies = "None";
    }

    echo "<p><b>Name:</b> $name</p>";
    echo "<p><b>Email:</b> $email</p>";
    echo "<p><b>Phone:</b> $phone</p>";
    echo "<p><b>Gender:</b> $gender</p>";
    echo "<p><b>Course:</b> $course</p>";
    echo "<p><b>Hobbies:</b> $hobbies</p>";
    echo "<p><b>Address:</b> $address</p>";

    ?>

</body>
</html>