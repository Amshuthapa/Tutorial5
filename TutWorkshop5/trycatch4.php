<?php
try {
    $num = 10;
    $div = 0;

    if ($div == 0) {
        throw new Exception("Cannot divide by zero!");
    }

    echo $num / $div;

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
