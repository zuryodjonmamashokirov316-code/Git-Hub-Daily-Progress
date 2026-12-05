<?php
$natija = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $son1 = (float) $_POST["son1"];
    $son2 = (float) $_POST["son2"];
    $amal = $_POST["amal"];

    switch ($amal) {
        case "+":
            $natija = $son1 + $son2;
            break;
        case "-":
            $natija = $son1 - $son2;
            break;
        case "*":
            $natija = $son1 * $son2;
            break;
        case "/":
            if ($son2 != 0) {
                $natija = $son1 / $son2;
            } else {
                $natija = "Nolga bo'lish mumkin emas!";
            }
            break;
    }

    echo "Natija: " . $natija;
}
?>

<form method="post">
    <input type="number" step="any" name="son1" placeholder="1-son" required>
    <select name="amal">
        <option value="+">+</option>
        <option value="-">-</option>
        <option value="*">*</option>
        <option value="/">/</option>
    </select>
    <input type="number" step="any" name="son2" placeholder="2-son" required>
    <button type="submit">Hisoblash</button>
</form>