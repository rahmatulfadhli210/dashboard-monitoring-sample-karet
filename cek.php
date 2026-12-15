<?php
$conn = mysqli_connect("127.0.0.1", "root", "", "", 3307);

if ($conn) {
    echo "MySQL hidup!";
} else {
    echo "MySQL mati!";
}
?>