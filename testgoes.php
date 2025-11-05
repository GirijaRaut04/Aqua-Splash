<?php

session_start(); //start the PHP_session function 

date_default_timezone_set("Africa/Kinshasa");

error_reporting(0);
require 'vars.php';


$url = GENURL."GetPriceCardMasterB2C";
$ch = curl_init($url);
$params = json_encode(array("ORGANIZATIONCODE" => ORGANIZATIONCODE, "ISSUER" => ISSUER, "DATE" => $carddate));

curl_setopt($ch, CURLOPT_VERBOSE, true);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, $params);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
if (curl_errno($ch)) {
    $error_msg = curl_error($ch);
}
$result_data = json_decode($result);
if (!curl_errno($ch)) {
  $info = curl_getinfo($ch);
  echo 'Took ', $info['total_time'], ' seconds to send a request to ', $info['url'], "\n";
}


// print "<pre>";
// print_r($result_data);
// print "</pre>";
curl_close($ch);
// var_dump($result_data); die;


$host = '172.105.43.113';
$ports = array(21, 25, 80, 110, 443, 3306, 3002);

foreach ($ports as $port)
{
    $connection = @fsockopen($host, $port);

    if (is_resource($connection))
    {
        echo '<h2>' . $host . ':' . $port . ' ' . '(' . getservbyport($port, 'tcp') . ') is open.</h2>' . "\n";

        fclose($connection);
    }

    else
    {
        echo '<h2>' . $host . ':' . $port . ' is not responding.</h2>' . "\n";
    }
}



?>