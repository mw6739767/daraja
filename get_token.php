<?php
date_default_timezone_set('Africa/Nairobi');


$consumerKey = 'XO56u9alguztQFeSIK8UxFdNLJnWIDxp3ycjVkxfnfAfGZqd';
$consumerSecret = 'V6O8G4xI2Ct5sLBBUNnngZVTTXmUGavJcJKM3uri1LChhBGSAVlUJTcetoOG2FwK';

$credentials = base64_encode($consumerKey . ':' . $consumerSecret);


$url = "https://api.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials";

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Basic $credentials",
    "Cache-Control: no-cache"
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true); 

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
if (curl_errno($ch)) {
    echo "Curl error: " . curl_error($ch) . "\n";
    exit(1);
}
curl_close($ch);


if ($httpCode !== 200) {
    echo "HTTP Error: $httpCode\n";
    echo "Raw response: $response\n";
    exit(1);
}

$data = json_decode($response, true);
if (!isset($data['access_token'])) {
    echo "Haikuweza kupata access_token. Jibu: $response\n";
    exit(1);
}

echo "Access Token: " . $data['access_token'] . "\n";
echo "Expires In: " . $data['expires_in'] . " seconds\n";