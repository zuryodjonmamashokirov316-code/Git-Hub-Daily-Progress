<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ism = htmlspecialchars($_POST["ism"]);
    echo "Xush kelibsiz, " . $ism . "!";
}
?>

<form method="post">
    <input type="text" name="ism" placeholder="Ismingizni kiriting">
    <button type="submit">Yuborish</button>
</form>