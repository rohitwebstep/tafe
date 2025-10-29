<?php

$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://qasupplws01.tafechannel.com/tfexVI624?client_id=60a1137bbf3b4d21b885939acf6c5271&client_secret=aa95fbbc815c438e9e68fb1c0ac3eee3',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_HTTPHEADER => array(
    'Content-Type: application/json',
    'Authorization: Basic UVdTRFIwMjUxOlJOUCMlcXdzZHIwMjUx',
    'Cookie: cookiesession1=678A8C7DA6D0C91F34BC65364E7A461B'
  ),
  CURLOPT_SSL_VERIFYPEER => false, // Disable SSL verification
  CURLOPT_SSL_VERIFYHOST => false, // Disable host verification
));

$response = curl_exec($curl);

curl_close($curl);
echo $response;
