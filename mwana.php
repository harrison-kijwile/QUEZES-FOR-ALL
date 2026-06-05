<?php
// 1. Kutangaza variables (Student Info)
$student_name = "Amiri";
$age = 20;
$course = "Web Development";

// 2. Kutoa salamu kwa kutumia variables hizo
echo "<h2>Taarifa za Mwanafunzi</h2>";
echo "Habari, mimi naitwa " . $student_name . ". <br>";
echo "Nina umri wa miaka " . $age . " na ninasomea kozi ya " . $course . ".<br>";

echo "<hr>"; // Mstari wa kutenganisha

// 3. Kutumia 'for loop' kuchapisha namba 1 mpaka 10
echo "<h3>Namba 1 mpaka 10:</h3>";
for ($i = 1; $i <= 10; $i++) {
    echo $i . " ";
}

echo "<hr>";

// 4. Kutumia 'if-else' kuangalia kama namba ni Shufwa (Even) au Kapa (Odd)
$namba = 7; // 

echo "<h3>Uhakiki wa Namba (Even or Odd):</h3>";
if ($namba % 2 == 0) {
    echo "Namba " . $namba . " ni namba ya Shufwa (Even).";
} else {
    echo "Namba " . $namba . " ni namba ya Kapa (Odd).";
}
?>