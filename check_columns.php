<?php
require_once 'plugin/database.php';

$query = "DESCRIBE peminjaman";
$result = mysqli_query($conn, $query);

while ($row = mysqli_fetch_assoc($result)) {
    echo $row['Field'] . "\n";
}
