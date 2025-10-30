<?php

$mahasiswa = [
    ["Aran", "23001", "Informatika"],
    ["Rinz", "23002", "Sistem Informasi"],
    ["Budi", "23003", "Teknik Komputer"]
];

echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr><th>No</th><th>Nama</th><th>NIM</th><th>Jurusan</th></tr>";

for ($i = 0; $i < count($mahasiswa); $i++) {
    echo "<tr>";
    echo "<td>" . ($i + 1) . "</td>";
    echo "<td>" . $mahasiswa[$i][0] . "</td>";
    echo "<td>" . $mahasiswa[$i][1] . "</td>";
    echo "<td>" . $mahasiswa[$i][2] . "</td>";
    echo "</tr>";
}

echo "</table>";
?>
