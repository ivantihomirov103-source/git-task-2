<?php
$matrix = [
    [3, 8, 1],
    [7, 2, 9],
    [4, 6, 5]
];

$max = $matrix[0][0];
foreach ($matrix as $row) {
    foreach ($row as $value) {
        if ($value > $max) {
            $max = $value;
        }
    }
}

echo "Максимальный элемент: " . $max . "\n";