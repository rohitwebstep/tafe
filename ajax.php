<?php

include('connection.php');
include('auth.php');
include('api-function.php');
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $function = $_POST['function'] ?? null;
    $apiRequest = $_POST['apiRequest'] ?? null;
    $requestID = $_POST['requestID'] ?? null;

    if ($function == 'apiRequest' && !empty($apiRequest) && !empty($apiRequest) && !empty($requestID)) {
        if ($apiRequest == 'send') {
            $ajaxResponse = [
                'status' => true,
                'apiRequest' => $apiRequest,
                'requestID' => $requestID
            ];
        }elseif ($apiRequest == 're-send') {
            $ajaxResponse = [
                'status' => true,
                'apiRequest' => $apiRequest,
                'requestID' => $requestID
            ];
        }elseif ($apiRequest == 'cancel') {
            $ajaxResponse = [
                'status' => false,
                'function' => 'cancel'
            ];
            $request_info_query = mysqli_query($con, "SELECT * FROM `uploadfiles` WHERE `id` = '$requestID'");
            if($request_info_query){
                if(mysqli_num_rows($request_info_query) > 0){
                    $requestInfo = mysqli_fetch_assoc($request_info_query);
                    $apiResponse = json_decode($requestInfo['response']);

                    $keyID = $apiResponse->Key_ID ?? null;
                    $vendorCode = $requestInfo['vendor_code'] ?? null;
                    $invoiceNumber = $requestInfo['invoice_number'] ?? null;
                    $invoiceDate = $requestInfo['invoice_date'] ?? null;
                    $PONumber = $requestInfo['po_number'] ?? null;
                    $deliveryLocationCode = $requestInfo['delivery_code'] ?? null;
                    $cancellationReason = 'N/A';

                    $cancellationReqArr = [
                        'invoiceCancellationReq' => [
                            "keyId" => $keyID,
                            "vendorCode" => $vendorCode,
                            "invoiceNumber" => $invoiceNumber,
                            "invoiceDate" => $invoiceDate,
                            "PONumber" => $PONumber,
                            "deliveryLocationCode" => $deliveryLocationCode,
                            "cancellationReason" => $cancellationReason,
                        ]
                    ];

                    if(!empty($keyID) && $keyID != null && !empty($vendorCode) && $vendorCode != null && !empty($invoiceNumber) && $invoiceNumber != null && !empty($invoiceDate) && $invoiceDate != null && !empty($PONumber) && $PONumber != null && !empty($deliveryLocationCode) && $deliveryLocationCode != null && !empty($cancellationReason) && $cancellationReason != null){
                        $OAuthResponse = generateOAuthApi();
                        $responseArr = json_decode($OAuthResponse);
                        $response = json_encode($responseArr);
                        if (isset($invoiceArr->responseCode) && $responseArr->responseCode !=+ 200) {
                            $ajaxResponse['responseCode'] = $responseCode = $responseArr->responseCode ?? 'N/A';
                            $ajaxResponse['msg'] = $msg = $responseArr->responseText ?? 'Something went wrong.';
                        } else {
                            if(isset($responseArr->accessToken->access_token) && !empty($responseArr->accessToken->access_token)){
                                $OAuthToken = $responseArr->accessToken->access_token;
                                $cancellationReqJson = json_encode($cancellationReqArr);
                                $cancellationResponse = invoiceCancellationApi($cancellationReqJson, $OAuthToken);
                                $cancellationArr = json_decode($cancellationResponse);
                                $response = json_encode($cancellationArr);
                                if(!empty($cancellationArr->invoiceCancellationResp)){
                                    if (isset($cancellationArr->invoiceCancellationResp->statusCode) && $cancellationArr->invoiceCancellationResp->statusCode !== 'C000' && $cancellationArr->invoiceCancellationResp->statusCode !== 'C200') {
                                        $ajaxResponse['responseCode'] = $cancellationArr->invoiceCancellationResp->statusCode ?? 'N/A';
                                        $ajaxResponse['msg'] = $cancellationArr->invoiceCancellationResp->statusMsg ?? 'Something went wrong.';
                                        $ajaxResponse['status'] = false;
                                    }else{
                                        $responseCode = $cancellationArr->invoiceCancellationResp->statusCode ?? 'C200';
                                        $ajaxResponse['responseCode'] = $cancellationArr->invoiceCancellationResp->statusCode ?? 'N/A';
                                        $ajaxResponse['msg'] = $cancellationArr->invoiceCancellationResp->statusMsg ?? 'Successfully Invoice Uploaded';
                                        $ajaxResponse['status'] = $overallStatus = true;
                                        mysqli_query($con, "INSERT INTO `invoice_cancellation_requests` (`entry_id`, `response`) VALUES('$requestID', '$response')");
                                        mysqli_query($con, "UPDATE `uploadfiles` SET `status` = 3 WHERE `id` = '$requestID'");
                                    }
                                }else{
                                    $ajaxResponse['status'] = false;
                                    $ajaxResponse['msg'] = $responseArr->message ?? 'Empty Response.';
                                }
                            }else{
                                $ajaxResponse['status'] = false;
                                $ajaxResponse['msg'] = $responseArr->message ?? 'Token not recieved.';
                            }
                        }
                    }
                }else{
                    $ajaxResponse = [
                        'status' => false,
                        'msg' => 'No Data Found.'
                    ];
                }
            }else{
                $ajaxResponse = [
                    'status' => false,
                    'msg' => mysqli_error($con)
                ];
            }
        }elseif($apiRequest == 'view-response-json'){
            $ajaxResponse = [
                'status' => false,
                'function' => 'view-response-json'
            ];
            $request_info_query = mysqli_query($con, "SELECT * FROM `uploadfiles` WHERE `id` = '$requestID'");
            if($request_info_query){
                if(mysqli_num_rows($request_info_query) > 0){
                    $requestInfo = mysqli_fetch_assoc($request_info_query);
                    if($requestInfo['status'] != 3){
                        $ajaxResponse['status'] = true;
                        $ajaxResponse['json_response'] = json_decode($requestInfo['response']);
                    }else{
                        $cancel_info_query = mysqli_query($con, "SELECT * FROM `invoice_cancellation_requests` WHERE `entry_id` = '$requestID'");
                        if($cancel_info_query){
                            if(mysqli_num_rows($cancel_info_query) > 0){
                                $cancelInfo = mysqli_fetch_assoc($cancel_info_query);
                                $ajaxResponse['status'] = true;
                                $ajaxResponse['json_response'] = json_decode($cancelInfo['response']);
                            }else{
                                $ajaxResponse = [
                                    'status' => false,
                                    'msg' => 'No Data Found.'
                                ];
                            }
                        }else{
                            $ajaxResponse = [
                                'status' => false,
                                'msg' => mysqli_error($con)
                            ];
                        }
                    }
                    $apiResponse = json_decode($requestInfo['response']);
                }else{
                    $ajaxResponse = [
                        'status' => false,
                        'msg' => 'No Data Found.'
                    ];
                }
            }else{
                $ajaxResponse = [
                    'status' => false,
                    'msg' => mysqli_error($con)
                ];
            }
        }else{
            $ajaxResponse = [
                'status' => true,
                'apiRequest' => $apiRequest,
                'requestID' => $requestID
            ];
        }
    } else {
        $ajaxResponse = [
            'status' => 'error',
            'message' => 'Invalid request parameters'
        ];
    }
} else {
    $ajaxResponse = [
        'status' => 'error',
        'message' => 'Invalid request method'
    ];
}

echo json_encode($ajaxResponse);
?>
