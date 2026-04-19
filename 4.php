<?php

$messages = [
    "Hello from PHP!",
    "Today is your lucky day!",
    "Keep coding!",
    "Randomness activated!",
    "PHP says hi!"
];

$random = $messages[array_rand($messages)];

echo $random;

?>