<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$message = trim($_POST["message"] ?? "");

$errors = [];

if ($name === "" || strlen($name) > 80) {
    $errors[] = "Please enter a valid name.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
    $errors[] = "Please enter a valid email address.";
}

if ($message === "" || strlen($message) > 2000) {
    $errors[] = "Please enter a valid message.";
}

function safe($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Contact Response | Digital India</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header class="header">
    <a href="index.php" class="logo">
        <span>🇮🇳</span>
        <span>Digital<span class="orange">India</span></span>
    </a>
</header>


<section class="contact-section">

    <div class="contact-info">

        <?php if (!empty($errors)): ?>

            <span class="eyebrow">FORM VALIDATION</span>

            <h2 class="section-title">
                Please Check Your Details
            </h2>

            <?php foreach ($errors as $error): ?>

                <p><?php echo safe($error); ?></p>

            <?php endforeach; ?>

        <?php else: ?>

            <span class="eyebrow">MESSAGE VALIDATED</span>

            <h2 class="section-title">
                Thank You, <span class="orange"><?php echo safe($name); ?>!</span>
            </h2>

            <p>
                Your contact form details have been
                successfully validated.
            </p>

            <p>
                This is an educational website demonstration.
                Your message has not been stored or emailed.
            </p>

        <?php endif; ?>

        <br>

        <a href="index.php" class="btn primary-btn">
            ← Return to Home
        </a>

    </div>

</section>


<footer class="footer">

    <div class="footer-bottom">
        <p>Digital India | Educational Website Project</p>
    </div>

</footer>

</body>
</html>
