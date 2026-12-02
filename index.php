<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ball = (int) $_POST["ball"];

    if ($ball >= 86) {
        echo "Baho: 5 (A'lo)";
    } elseif ($ball >= 71) {
        echo "Baho: 4 (Yaxshi)";
    } elseif ($ball >= 56) {
        echo "Baho: 3 (Qoniqarli)";
    } else {
        echo "Baho: 2 (Qoniqarsiz)";
    }
}
?>

<form method="post">
    <input type="number" name="ball" placeholder="Ballni kiriting" min="0" max="100">
    <button type="submit">Aniqlash</button>
</form>