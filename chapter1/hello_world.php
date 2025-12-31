<?php
//連想配列のvalueを取得
$associative_array =[ "name" => "Alice", "age" => 30, "city" => "Wonderland" ];
var_dump($associative_array["name"]); // =>Alice
var_dump($associative_array["age"]);  // =>30
var_dump($associative_array["city"]);  // =>Wonderland

//複数の連想配列を1つにまとめる
$associative_array1 = [ "name" => "Alice", "age" => 30 ];
$associative_array2 = [ "city" => "Wonderland" ];
$merged_associative_array = array_merge($associative_array1, $associative_array2);
var_dump($merged_associative_array);

//連想配列の繰り返し処理
$associative_array = [
    "name" => "Alice",
    "age" => 30,
    "city" => "Wonderland"
];
foreach ($associative_array as $key => $value) { //$keyと$valueに分けるのがポイント
    echo "{$key}: {$value}" . PHP_EOL; //リテラル表現で出力
    //$str .= "{$key}は、{$s}です。"; 代入演算子 .= これで文字列に追加して連結できる
}