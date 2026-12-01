<?php
$points = [18, 24, 12, 30, 27, 9, 21, 15];

$points[] = 24;
$totalStudents = count($points);
$firstResult = $points[0];
$lastResult = $points[$totalStudents - 1];

echo "<h2>Část A – Základní údaje</h2>";
echo "<p>Celkový počet žáků: <strong>$totalStudents</strong></p>";
echo "<p>První výsledek: <strong>$firstResult bodů</strong></p>";
echo "<p>Poslední výsledek: <strong>$lastResult bodů</strong></p>";

echo "<h2>Část B – Seznam výsledků</h2>";
echo "<ol>";
foreach ($points as $point) {
    echo "<li>$point bodů</li>";
}
echo "</ol>";

$sum = 0;
foreach ($points as $point) {
    $sum += $point;
}
$average = round($sum / $totalStudents, 2);

echo "<h2>Část C – Součet a průměr</h2>";
echo "<p>Celkový součet bodů: <strong>$sum</strong></p>";
echo "<p>Průměrný počet bodů: <strong>$average</strong></p>";


$passed = 0;
$failed = 0;

foreach ($points as $point) {
    if ($point >= 15) {
        $passed++;
    } else {
        $failed++;
    }
}

echo "<h2>Část D – Úspěšnost žáků</h2>";
echo "<p>Test splnilo (&ge; 15 bodů): <strong>$passed žáků</strong></p>";
echo "<p>Test nesplnilo (&lt; 15 bodů): <strong>$failed žáků</strong></p>";


$excellent = 0;
$max = $points[0];

foreach ($points as $point) {
    if ($point >= 25) {
        $excellent++;
    }
    if ($point > $max) {
        $max = $point;
    }
}

echo "<h2>Část E – Výborní a maximum</h2>";
echo "<p>Počet žáků s alespoň 25 body: <strong>$excellent</strong></p>";
echo "<p>Nejvyšší dosažený počet bodů: <strong>$max</strong></p>";
?>