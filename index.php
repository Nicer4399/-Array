<?php
// Array แรก
$array1 = array(
    "a" => "apple",
    "b" => "bee",
    "c" => "cat",
    "d" => "dog"
);

// Array ที่สอง
$array2 = array(
    "a" => "apple",
    "b" => "boy",
    "c" => "cat",
    "d" => "dog"
);

// รวม Array ทั้งสอง (ค่าซ้ำจะถูกแทนที่ด้วย array ตัวหลัง)
$mergedArray = array_merge($array1, $array2);

// แสดงผลลัพธ์
echo "<h2>Array 1</h2><pre>";
print_r($array1);
echo "</pre>";

echo "<h2>Array 2</h2><pre>";
print_r($array2);
echo "</pre>";

echo "<h2>Merged Array</h2><pre>";
print_r($mergedArray);
echo "</pre>";
?>