<?php
$a = 302;
$b = 101;

function add($a, $b) { return $a + $b; }
function sub($a, $b) { return $a - $b; }
function mul($a, $b) { return $a * $b; }
function div($a, $b) { return round($a / $b); }

function oddEven($n) {
    if ($n == 0) {return "Zero";
    }else{
    return $n % 2 == 0 ? "Even" : "Odd";}
}

function isPrime($n): bool {
    if ($n < 2 || floor($n) != $n) return false;
    for ($i = 2; $i <= sqrt($n); $i++) {
        if ($n % $i == 0) return false;
    }
    return true;
}

function display($name, $n) {
    echo "$name: $n - " . oddEven($n) . " - " .
         (isPrime($n) ? "Prime" : "Not Prime") . "<br>";
}

display("Addition", add($a, $b));
display("Subtraction", sub($a, $b));
display("Multiplication", mul($a, $b));
display("Division", div($a, $b));

echo "<br><br>". "Mon Mapi-ot" . "<br>";
echo "Maria Corazon Mascardo" . "<br>";
?>