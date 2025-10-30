<?php

$buah = ["Naga", "Durian", "Semangka", "Sirsak", "Anggur"];

echo "Daftar Buah:<br>";
for ($i = 0; $i < count($buah); $i++) {
    echo ($i + 1) . ". " . $buah[$i] . "<br>";
}
?>
