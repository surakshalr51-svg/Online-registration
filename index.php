<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $courses = isset($_POST['courses']) ? $_POST['courses'] : [];
    $notes = htmlspecialchars($_POST['notes']);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Online Application Form</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>

<div class="container">

<h1>Online Application Form</h1>

<?php if ($_SERVER["REQUEST_METHOD"] == "POST"): ?>

<p class="success">Application Submitted Successfully!</p>

<div class="details">
<h3>Your Submitted Details:</h3>
<p><b>Name:</b> <?= $name ?></p>
<p><b>Email:</b> <?= $email ?></p>
<p><b>Phone:</b> <?= $phone ?></p>
<p><b>Course:</b> <?= htmlspecialchars(implode(", ", $courses)) ?></p>
<p><b>Notes:</b> <?= $notes ?></p>
</div>

<?php endif; ?>

<form method="POST" id="appForm">

<label>Full Name:</label>
<input type="text" name="name" required>

<label>Email Address:</label>
<input type="email" name="email" required>

<label>Phone Number:</label>
<input type="tel" name="phone" id="phone" maxlength="10" required>

<label>Select Course:</label>

<div class="courses">
<label><input type="checkbox" name="courses[]" value="Computer Science"> Computer Science</label>
<label><input type="checkbox" name="courses[]" value="Electronics"> Electronics</label>
<label><input type="checkbox" name="courses[]" value="Mechanical"> Mechanical</label>
<label><input type="checkbox" name="courses[]" value="Civil"> Civil</label>
</div>

<label>Additional Notes:</label>
<textarea name="notes" rows="4"></textarea>

<button type="submit">Submit Application</button>

</form>
</div>

<script src="script.js"></script>
</body>
</html>
