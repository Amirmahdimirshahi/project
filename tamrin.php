<?php

$x= 10;
$message="sddddd";
if($x++>10 && $x <12){
    
    $message="Message A.";
}else {
   
    $message="Message B";
}
?>


<div style="border:1px solid">
<?php
print 'سوال 1:';
echo '<br>';
echo '$x= 10;
$message="sddddd";
if($x++>10 && $x <12){
    
    $message="Message A.";
}else {
   
    $message="Message B";
}
?></12>';
echo '<br>';
print"what does this code output:";
echo '<br>';
 echo $message; 
?>
</div>
<br>

<div style="border:1px solid">
<?php
print 'سوال 2';
echo '<br>';
echo 'for ($i = 1; $i <= 5; $i++) {
    $square = $i * $i;
    echo "<tr><td>$i</td><td>$square</td></tr>";
}

echo "</table>";';
echo '<br>';
echo"Using a for loop create a table of numbers 1-5 and therir squeres:";
echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr><th>Number</th><th>Square</th></tr>";

for ($i = 1; $i <= 5; $i++) {
    $square = $i * $i;
    echo "<tr><td>$i</td><td>$square</td></tr>";
}

echo "</table>";
?>

</div>

<br> 


<div style="border:1px solid">
<?php
print "سوال 3";
echo '<br>';
echo ' $f = -50;
while ($f <= 50) {
    $c = (5/9)*($f - 32);
    echo "fahrenheit : $f -> Celsius :" .round($c , 3); 
    $f += 5;
}';
echo "<br>";
echo "Convert Fahrenheit to Celsius for temperatures from -50 to 50 in 5 increments using a while loop:";
echo "<br>";
echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr><th>fahrenheit</th><th>celsius</th></tr>";
 $f = -50;
 $sh = 0;
echo "<br>";
while ($f <= 50) {
    $c = (5/9)*($f - 32);
    $sh = round($c , 3); 
    echo "<tr><td>$f</td><td>$sh</td></tr>";
    $f += 5;
}
?>
</div>