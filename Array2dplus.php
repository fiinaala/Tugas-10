<?php

$nilai = [
    ["nama" => "Kasino", "tugas" => 85, "uts" => 75, "uas" => 85],
    ["nama" => "Dono", "tugas" => 95, "uts" => 88, "uas" => 92],
    ["nama" => "Indro", "tugas" => 80, "uts" => 65, "uas" => 78]
];

foreach ($nilai as $data) {
    echo "Nama: " . $data["nama"] . "<br>";
    echo "Nilai Tugas: " . $data["tugas"] . "<br>";
    echo "Nilai UTS: " . $data["uts"] . "<br>";
    echo "Nilai UAS: " . $data["uas"] . "<br>";
    echo "---------------------------<br>";
}
?>
