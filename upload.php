<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_FILES['result']) && $_FILES['result']['error'] === UPLOAD_ERR_INI_SIZE) {
        echo "<p style='color:red;text-align:center;'>File too large (Max 10MB).</p>";
        exit;
    }

    $password = $_POST['password'] ?? '';

    if ($password !== 'upload.abe.result') {
        echo "<p style='color:red;text-align:center;'>Wrong password</p>";
        exit;
    }

    $matric   = trim($_POST['matric'] ?? '');
    $level    = trim($_POST['level'] ?? '');
    $semester = trim($_POST['semester'] ?? '');

    if (!isset($_FILES['result']) || $_FILES['result']['error'] !== 0) {
        echo "<p style='color:red;text-align:center;'>File upload error.</p>";
        exit;
    }

    $allowed = ['pdf'];
    $fileName = $_FILES['result']['name'];
    $fileTmp  = $_FILES['result']['tmp_name'];
    $fileSize = $_FILES['result']['size'];
    $fileExt  = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if (!in_array($fileExt, $allowed)) {
        echo "<p style='color:red;text-align:center;'>Only PDF files allowed.</p>";
        exit;
    }

    if ($fileSize > 10 * 1024 * 1024) {
        echo "<p style='color:red;text-align:center;'>File too large (Max 10MB).</p>";
        exit;
    }

    if (!is_dir('uploads')) {
        mkdir('uploads', 0755, true);
    }

    $safeName = uniqid('result_', true) . '.pdf';
    $target = 'uploads/' . $safeName;

    if (move_uploaded_file($fileTmp, $target)) {

        $data = [
            $matric,
            $level,
            $semester,
            $safeName
        ];

        file_put_contents(__DIR__ . '/results.txt', implode(',', $data) . "\n", FILE_APPEND | LOCK_EX);

        echo "<p style='color:lightgreen;text-align:center;'>Result uploaded successfully.</p>";

    } else {
        echo "<p style='color:red;text-align:center;'>Upload failed.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Upload Result</title>

<style>
body { margin: 0; background-image: url(loginbg.jpeg); background-size: cover; background-repeat: no-repeat; background-position: center; font-family: Arial, sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; }
form { color: white; width: 90%; max-width: 400px; padding: 40px; background-color: rgba(0, 0, 0, 0.5); box-shadow: 6px 7px 8px black; border-radius: 10px; }
input, select { width: 100%; padding: 8px; margin-top: 5px; border-radius: 5px; border: none; }
button { color: white; font-weight: 300; cursor: pointer; padding: 10px 20px; border-radius: 50px; background-color: rgba(7, 7, 7, 0.7); border: none; width: 100%; }
header { position: absolute; top: 15px; right: 15px; width: 60px; }
img { width: 100%; height: auto; }
@media (max-width: 480px) { form { padding: 25px; } button { padding: 12px; } }
</style>
</head>

<body>
<header>
  <img src="abe logo.png" alt="">
</header>

<form method="POST" enctype="multipart/form-data">
<center><br><br>
Matric:
<input name="matric" required>
<br><br>
Level:
<select name="level" required>
    <option value="year one">Year One</option>
    <option value="year two">Year Two</option>
    <option value="year three">Year Three</option>
    <option value="year four">Year Four</option>
    <option value="year five">Year Five</option>
</select>
<br><br>
Semester:
<select name="semester" required>
<option value="First">First</option>
<option value="Second">Second</option>
</select>
<br><br>
<!-- Course:
<input name="course" required>
<br><br> -->
Result (PDF only):
<input type="file" name="result" accept=".pdf" required>
<br><br>
Password:
<input type="password" name="password" required>
<br><br>
<button type="submit">Upload</button>
<a href="index.html">go back</a>
</center>
</form>

</body>
</html>