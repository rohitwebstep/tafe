<?php
$adminID = $_SESSION['id'];
$credentialsQuery = mysqli_query($con, "SELECT * FROM `app_credentials` WHERE `admin_id` = '$adminID'");
if ($credentialsQuery && mysqli_num_rows($credentialsQuery) > 0) {
    $credentialsInfo = mysqli_fetch_assoc($credentialsQuery);

    $requiredFields = ['environment', 'client_id', 'client_secret', 'username', 'password'];
    $urls = $credentialsInfo['environment'] == 1 
        ? ['oauth', 'invoice', 'cancel'] 
        : ['oauth_sandbox', 'invoice_sandbox', 'cancel_sandbox'];

    foreach (array_merge($requiredFields, $urls) as $field) {
        if ($field !== 'environment' && empty($credentialsInfo[$field])) {
            $ajaxResponse = ['status' => false, 'msg' => 'Required credentials or URLs are missing or invalid.'];
            break;
        }
    }

    if (!isset($ajaxResponse)){
        $oauth = $credentialsInfo[$urls[0]];
        $invoice = $credentialsInfo[$urls[1]];
        $cancel = $credentialsInfo[$urls[2]];
        $authBase64 = base64_encode($credentialsInfo['username'].':'.$credentialsInfo['password']);
    }
} else {
    $ajaxResponse = ['status' => false, 'msg' => $credentialsQuery ? 'No Data Found.' : mysqli_error($con)];
}

if (isset($ajaxResponse)){
    print_r($ajaxResponse);
    echo json_encode($ajaxResponse);
    exit();
}

function generateOAuthApi() {
    global $oauth, $credentialsInfo, $authBase64;
    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => $oauth.'?client_id='.$credentialsInfo['client_id'].'&client_secret='.$credentialsInfo['client_secret'],
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_HTTPHEADER => array(
        'Content-Type: application/json',
        'Authorization: Basic '.$authBase64,
      ),
    ));

    $response = curl_exec($curl);

    if (curl_errno($curl)) {
        $error_msg = 'Error:' . curl_error($curl);
        curl_close($curl);
        return $error_msg;
    }

    curl_close($curl);
    return $response;
}

function invoiceApi($jsonData, $token) {
    global $invoice;
    $curl = curl_init();

    curl_setopt_array($curl, array(
        CURLOPT_URL => $invoice,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => $jsonData,
        CURLOPT_HTTPHEADER => array(
            'Content-Type: application/json',
            'Authorization: Bearer ' . $token
        ),
    ));

    $response = curl_exec($curl);

    if (curl_errno($curl)) {
        $error_msg = 'Error:' . curl_error($curl);
        curl_close($curl);
        return $error_msg;
    }

    curl_close($curl);
    return $response;
}

function invoiceCancellationApi($jsonData, $token){
    global $cancel;
    $curl = curl_init();
    curl_setopt_array(
        $curl,
        array(
            CURLOPT_URL => $cancel,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'PUT',
            CURLOPT_POSTFIELDS => $jsonData,
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'Authorization: Bearer ' . $token
            ),
        )
    );
    $response = curl_exec($curl);
    if (curl_errno($curl)) {
        $error_msg = 'Error:' . curl_error($curl);
        curl_close($curl);
        return $error_msg;
    }
    curl_close($curl);
    return $response;
}