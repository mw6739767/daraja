<?php

date_default_timezone_set('Africa/Nairobi');

// SAFARICOM API CREDENTIALS (Go Live)
$consumerKey = 'XO56u9alguztQFeSIK8UxFdNLJnWIDxp3ycjVkxfnfAfGZqd';
$consumerSecret = 'V6O8G4xI2Ct5sLBBUNnngZVTTXmUGavJcJKM3uri1LChhBGSAVlUJTcetoOG2FwK';
$BusinessShortCode = '3545597'; // HO number
$Passkey = 'e947aa20a36302e7eb81d3d89ac27a5bdf9f57c63fa35f1664a939100abf6f21';

$PartyB = '3780556'; // Till number
$TransactionType = 'CustomerBuyGoodsOnline';

$Timestamp = date('YmdHis');
$Password = base64_encode($BusinessShortCode . $Passkey . $Timestamp);

// Request details
$phone = '254715278964'; // Customer phone number (in 254 format)
$Amount = 1;
$AccountReference = 'SAFARICOM REFUND';
$TransactionDesc = 'Payment to Safaricom Refund';
$CallBackURL = 'https://7c6db43e78bd.ngrok-free.app/callback_url.php'; // Replace with your live URL

// 1. Get Access Token
$credentials = base64_encode($consumerKey . ':' . $consumerSecret);
$url = 'https://api.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials';

$curl = curl_init($url);
curl_setopt($curl, CURLOPT_HTTPHEADER, ['Authorization: Basic ' . $credentials]);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($curl);
curl_close($curl);

$accessToken = json_decode($response)->access_token;

// 2. Send STK Push request
$url = 'https://api.safaricom.co.ke/mpesa/stkpush/v1/processrequest';

$stkPushData = [
    'BusinessShortCode' => $BusinessShortCode,
    'Password' => $Password,
    'Timestamp' => $Timestamp,
    'TransactionType' => $TransactionType,
    'Amount' => $Amount,
    'PartyA' => $phone,
    'PartyB' => $PartyB,
    'PhoneNumber' => $phone,
    'CallBackURL' => $CallBackURL,
    'AccountReference' => $AccountReference,
    'TransactionDesc' => $TransactionDesc
];

$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, $url);
curl_setopt($curl, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Bearer ' . $accessToken
]);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($stkPushData));
$response = curl_exec($curl);
curl_close($curl);

echo $response;

?>