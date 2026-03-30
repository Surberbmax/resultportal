<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $matric   = trim($_POST['checkMatric'] ?? '');
    $level    = trim($_POST['checkLevel'] ?? '');
    $semester = trim($_POST['checkSemester'] ?? '');

    $filePath = __DIR__ . '/results.txt';

    if (!file_exists($filePath)) {
        die("<p style='color:red;text-align:center;'>Results file missing.</p>");
    }

    $results = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($results as $row) {
        $data = explode(',', $row);

        if (count($data) !== 4) continue;

        list($m, $l, $s, $file) = $data;

        if ($m === $matric && $l === $level && $s === $semester) {

            $safeFile = basename($file);

            if (file_exists(__DIR__ . "/uploads/$safeFile")) {
                echo "<p style='color:white;text-align:center;'>Result found.<br>
                <a style='color:green;font-size:50px;' href='download.php?file=" . urlencode($safeFile) . "'>Download</a></p>";
            } else {
                echo "<p style='color:red;text-align:center;'>Result file missing.</p>";
            }

            exit;
        }
    }

    echo "<p style='color:red;text-align:center;'>Result not found</p>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Check Result</title>

<style>
body {
    margin: 0;
    background-image: url(loginbg.jpeg);
    background-size: cover;
    background-repeat: no-repeat;
    background-position: center;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
form {
    color: white;
    width: 90%;
    max-width: 420px;
    padding: 40px;
    background-color: rgba(0, 0, 0, 0.5);
    box-shadow: 6px 7px 8px black;
    border-radius: 10px;
}
input, select {
    width: 100%;
    padding: 8px;
    margin-top: 5px;
    border-radius: 5px;
    border: none;
}
button {
    color: white;
    font-weight: 300;
    cursor: pointer;
    padding: 10px 20px;
    border-radius: 50px;
    background-color: rgba(7, 7, 7, 0.7);
    border: none;
    width: 100%;
}
header {
    position: absolute;
    top: 15px;
    right: 15px;
    width: 60px;
}
img { width: 100%; height: auto; }
@media (max-width: 480px) {
    form { padding: 25px; }
    button { padding: 12px; }
}
</style>
</head>

<body>
<header>
    <img src="abe logo.png" alt="">
</header>

<form method="POST">
<center>
<br><br><br>
Matric:
<input name="checkMatric" required>
<br><br>
Level:
<select name="checkLevel" required>
    <option value="year one">Year One</option>
    <option value="year two">Year Two</option>
    <option value="year three">Year Three</option>
    <option value="year four">Year Four</option>
    <option value="year five">Year Five</option>
</select>
<br><br>
Semester:
<select name="checkSemester" required>
<option value="First">First</option>
<option value="Second">Second</option>
</select>
<br><br>
<!-- Course:
<input name="checkCourse" required>
<br><br> -->
<button type="submit">Check</button>
<a href="index.html">go back</a>
</center>
</form>
</body>
</html>