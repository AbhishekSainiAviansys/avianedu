<?php
$pattern = '^#([A-fa-f0-9]{6}|[A-fa-f0-9]{3})$';
$value = '#ff0000';
echo 'Pattern: ' . $pattern . PHP_EOL;
echo 'Value: ' . $value . PHP_EOL;
$result = preg_match($pattern, $value);
echo 'Result: ' . $result . PHP_EOL;
if ($result) {
    echo 'VALID' . PHP_EOL;
} else {
    echo 'INVALID' . PHP_EOL;
}