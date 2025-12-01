<?php
$fullname = $_POST['fullname'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$dob = $_POST['dob'];
$gender = $_POST['gender'];
$address = $_POST['address'];
$country = $_POST['country'];
$course = $_POST['course'];
$comments = $_POST['comments'];

$interests = isset($_POST['interests']) ? implode(", ", $_POST['interests']) : "None";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration Details</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(145deg, #7A3DF3, #4C64F3);
            margin: 0;
            padding: 40px 0;
        }

        .card {
            width: 450px;
            margin: auto;
            background: #fff;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.25);
        }

        h2 {
            text-align: center;
            margin-top: 0;
            color: #333;
        }

        p {
            font-size: 15px;
            margin: 10px 0;
            line-height: 1.4;
        }

        strong {
            color: #4C64F3;
        }

        .back-btn {
            display: block;
            width: 100%;
            background: linear-gradient(135deg, #4C64F3, #7A3DF3);
            padding: 12px;
            margin-top: 25px;
            text-align: center;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 15px;
        }

        .back-btn:hover {
            opacity: 0.9;
        }
    </style>

</head>
<body>

<div class="card">
    <h2>Registration Successful</h2>

    <p><strong>Name:</strong> <?= htmlspecialchars($fullname) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>
    <p><strong>Phone:</strong> <?= htmlspecialchars($phone) ?></p>
    <p><strong>Date of Birth:</strong> <?= htmlspecialchars($dob) ?></p>
    <p><strong>Gender:</strong> <?= htmlspecialchars($gender) ?></p>
    <p><strong>Address:</strong><br><?= nl2br(htmlspecialchars($address)) ?></p>
    <p><strong>Country:</strong> <?= htmlspecialchars($country) ?></p>
    <p><strong>Course:</strong> <?= htmlspecialchars($course) ?></p>
    <p><strong>Interests:</strong> <?= htmlspecialchars($interests) ?></p>
    <p><strong>Additional Comments:</strong><br><?= nl2br(htmlspecialchars($comments)) ?></p>

    <a href="index.html" class="back-btn">Back to Form</a>
</div>

</body>
</html>
