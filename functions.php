<?php

function bot($method,$data=[]){

$ch=curl_init();

curl_setopt(
$ch,
CURLOPT_URL,
API.$method
);

curl_setopt(
$ch,
CURLOPT_RETURNTRANSFER,
true
);

curl_setopt(
$ch,
CURLOPT_POSTFIELDS,
$data
);

$res=curl_exec($ch);

return json_decode(
$res,
true
);

}

function load($file){

if(!file_exists($file)){
return [];
}

return json_decode(
file_get_contents($file),
true
);

}

function save($file,$data){

file_put_contents(
$file,
json_encode(
$data,
JSON_PRETTY_PRINT
)
);

}