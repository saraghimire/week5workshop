<?php
require 'header.php';
require 'functions.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $name   = formatName($_POST['name']);
        $email  = $_POST['email'];
        $skills = $_POST['skills'];

        if (!validateEmail($email)) {
            throw new Exception("Invalid email format");
        }

        $skillsArray = cleanSkills($skills);
        saveStudent($name, $email, $skillsArray);

        $message = "Student saved successfully!";
    } catch (Exception $e) {
        $message = "Error: " . $e->getMessage();
    }
}
?>

<h2>Add Student Information</h2>

<form method="post">
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Skills (comma separated):<br>
    <textarea name="skills" required></textarea><br><br>
    <button type="submit">Save</button>
</form>

<p><?= $message ?></p>

<?php
require 'footer.php';
?>