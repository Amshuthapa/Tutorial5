<?php
$input = "<script>alert('hack');</script> Welcome";
$safe = htmlspecialchars($input);
echo $safe . "<br>";

$str = "  Hello World  ";
echo "Before trim: '$str'<br>";
echo "After trim: '" . trim($str) . "'";
?>
