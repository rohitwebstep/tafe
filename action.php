<?php
include ('connection.php');
include ('api-function.php');

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check password length
    if (strlen($password) < 8) {
        $_SESSION['errormessages'][] = "Password must be at least 8 characters long.";
        header('Location: index.php');
        exit();
    }

    // Hash the password using md5
    $hashed_password = md5($password);

    // Prepare SQL statement to prevent SQL injection
    $login = "SELECT * FROM admin WHERE email='$email' AND password='$hashed_password'";
    $runlogin = mysqli_query($con, $login);

    if ($runlogin) {
        $num_rows = mysqli_num_rows($runlogin);

        if ($num_rows > 0) {
            // Fetch the user details if needed
            $user = mysqli_fetch_assoc($runlogin);
            $_SESSION['id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $email;
            $_SESSION['successmessages'][] = "Login Successful!";
            header('Location: index.php');
            exit();
        } else {
            $_SESSION['errormessages'][] = "Login Failed. Try Again!";
            header('Location: login.php');
            exit();
        }
    } else {
        $_SESSION['errormessages'][] = "Server error.";
        header('Location: login.php');
        exit();
    }
    mysqli_close($con);
} else {
    include ('auth.php');
}

function cleanupAndRedirect($message, $status)
{
    session_start();
    if ($status === 'success') {
        $_SESSION['success_messages'][] = $message;
        header('Location: list.php');
    } elseif ($status === 'error') {
        $_SESSION['error_messages'][] = $message;
        header('Location: uploadfile.php');
    }
    exit;
}

function cleanupAndRedirectToEnv($message, $status)
{
    session_start();
    if ($status === 'success') {
        $_SESSION['success_messages'][] = $message;
        header('Location: app-env.php');
    } elseif ($status === 'error') {
        $_SESSION['error_messages'][] = $message;
        header('Location: app-env.php');
    }
    exit;
}

function fetchError($errorCode)
{
    $errorArray = [
        "IV0001" => "The Attached file is not a PDF",
        "IV0002" => "PDF attachment not found",
        "IV0003" => "Vendor Code is not valid",
        "IV0004" => "Invalid Vendor GST",
        "IV0005" => "Invalid Destination GST",
        "IV0006" => "Invalid Delivery location code",
        "IV0007" => "Invalid Invoice Number",
        "IV0008" => "Invalid PO number",
        "IV0009" => "Invalid invoice Date",
        "IV0011" => "Total Invoice Amount format not correct",
        "IV0012" => "CGST Total Amount format not correct",
        "IV0013" => "SGST Total Amount format not correct",
        "IV0014" => "IGST Total Amount format not correct",
        "IV0015" => "TCS format not correct",
        "IV0017" => "Basic Value format not correct",
        "IV0018" => "CGST Amount format not correct",
        "IV0019" => "SGST Amount format not correct",
        "IV0020" => "IGST Amount format not correct",
        "IV0021" => "Material Code not valid",
        "IV0022" => "HSN/SAC not valid",
        "IV0023" => "Quantity not valid",
        "IV0024" => "UOM not valid",
        "IV0025" => "Rate format not correct",
        "IV0026" => "Packing Charge format not correct",
        "IV0027" => "Freight Charge format not correct",
        "IV0028" => "JSON File Conversion Failed",
        "IV0029" => "PDF File Conversion Failed",
        "IV0030" => "Data Already Exist"
    ];
    return $errorArray[$errorCode];
}

if (isset($_POST['upload'])) {
    if (
        isset($_FILES['json_file'], $_FILES['pdf_file']) &&
        $_FILES['json_file']['error'] === UPLOAD_ERR_OK &&
        $_FILES['pdf_file']['error'] === UPLOAD_ERR_OK
    ) {

        // Define upload directories and generate unique ID and timestamp
        $pdfUploadDir = 'uploads/pdf/';
        $jsonUploadDir = 'uploads/json/';
        $uniqueId = uniqid();
        $timestamp = time();

        // JSON file handling
        $jsonFileTmpPath = $_FILES['json_file']['tmp_name'];
        $jsonFileName = $_FILES['json_file']['name'];
        $jsonFileExtension = strtolower(pathinfo($jsonFileName, PATHINFO_EXTENSION));

        if ($jsonFileExtension !== 'json') {
            cleanupAndRedirect("Error: The uploaded JSON file is not valid.", 'error');
        }

        // Generate unique filename for JSON file
        $jsonUniqueName = $uniqueId . '_' . $timestamp . '.' . $jsonFileExtension;
        $jsonFilePath = $jsonUploadDir . $jsonUniqueName;

        // PDF file handling
        $pdfFileTmpPath = $_FILES['pdf_file']['tmp_name'];
        $pdfFileName = $_FILES['pdf_file']['name'];
        $pdfFileExtension = strtolower(pathinfo($pdfFileName, PATHINFO_EXTENSION));

        if ($pdfFileExtension !== 'pdf') {
            cleanupAndRedirect("Error: The uploaded PDF file is not valid.", 'error');
        }

        // Generate unique filename for PDF file
        $pdfUniqueName = $uniqueId . '_' . $timestamp . '.' . $pdfFileExtension;
        $pdfFilePath = $pdfUploadDir . $pdfUniqueName;

        // Move uploaded PDF file to the upload directory
        if (!move_uploaded_file($pdfFileTmpPath, $pdfFilePath)) {
            cleanupAndRedirect("Error moving PDF file to destination folder.", 'error');
        }

        // Read JSON file content
        $json_fileContent = file_get_contents($jsonFileTmpPath);
        $jsonData = json_decode($json_fileContent, true);

        if (json_last_error() === JSON_ERROR_NONE) {
            // Convert PDF to base64
            $pdf_fileContent = file_get_contents($pdfFilePath);
            $pdfBase64 = base64_encode($pdf_fileContent);

            // Add base64 string to JSON data
            if (isset($jsonData['document']['data'][0])) {

                $allowedKeys = [
                    'Invoice',
                    'Vendor Code',
                    'Vendor GST',
                    'Destination GST',
                    'Delivery Location Code',
                    'Invoice Number',
                    'Invoice Date',
                    'PO Number',
                    'Total Invoice Amount',
                    'CGST Total Amount',
                    'SGST Total Amount',
                    'IGST Total Amount',
                    'TCS',
                    'LineItems',
                    'Material Code',
                    'HSN/SAC',
                    'Quantity',
                    'UOM',
                    'Rate',
                    'Basic Value',
                    'CGST Amount',
                    'SGST Amount',
                    'IGST Amount',
                    'Packing Charge',
                    'Freight Charge'
                ];

                $vendorCode = '';
                $invoiceNumber = '';
                $invoiceDate = '';
                $PONumber = '';
                $deliveryCode = '';

                $errors = [];
                $productError = [];
                foreach ($jsonData['document']['data'][0] as $jsonKey => $jsonValue) {
                    if (is_array($jsonValue) && $jsonKey == 'Invoice') {
                        foreach ($jsonValue[0] as $jsonSubKey => $jsonSubValue) {

                            if ($jsonSubKey == 'Vendor Code') {
                                $vendorCode = $jsonSubValue;
                            } elseif ($jsonSubKey == 'Invoice Number') {
                                $invoiceNumber = $jsonSubValue;
                            } elseif ($jsonSubKey == 'Invoice Date') {
                                $invoiceDate = $jsonSubValue;
                            } elseif ($jsonSubKey == 'PO Number') {
                                $PONumber = $jsonSubValue;
                            } elseif ($jsonSubKey == 'Delivery Location Code') {
                                $deliveryCode = $jsonSubValue;
                            }

                            if (is_array($jsonSubValue) && $jsonSubKey == 'LineItems') {
                                foreach ($jsonSubValue as $jsonSubSubKey => $jsonSubSubValue) {
                                    if (is_array($jsonSubSubValue)) {
                                        foreach ($jsonSubSubValue as $jsonSubSubSubKey => $jsonSubSubSubValue) {
                                            if (in_array($jsonSubSubSubKey, $allowedKeys) && (empty($jsonSubSubSubValue) || is_null($jsonSubSubSubValue))) {
                                                $productError[$jsonSubSubKey][] = $jsonSubSubSubKey;
                                            }
                                        }
                                    }
                                }
                            } else {
                                if (in_array($jsonSubKey, $allowedKeys) && empty($jsonSubValue)) {
                                    $errors[] = "$jsonSubKey";
                                }
                            }
                        }
                    } else {
                        if (in_array($jsonKey, $allowedKeys) && empty($jsonValue)) {
                            $errors[] = "$jsonKey";
                        }
                    }
                }

                if (!empty($errors) || !empty($productError)) {
                    $finalError = '';
                    $errorCounts = 0;

                    if (!empty($errors)) {
                        $errorCounts += count($errors);
                        $errorSupportString = (count($errors) > 1) ? 'are Empty in Invoice' : 'is Empty in Invoice';
                        $finalError .= implode(', ', $errors) . ' ' . $errorSupportString . "\n";
                    }

                    if ($errorCounts > 3) {
                        cleanupAndRedirect("Many fields are missing.", 'error');
                    }

                    if (!empty($productError)) {
                        $htmlOutput = '';

                        foreach ($productError as $key => $productErrors) {
                            if (!empty($productErrors)) {
                                $productErrorSupportString = (count($productErrors) > 1) ? 'are Empty.' : 'is Empty.';
                                $productName = $key + 1;
                                $errorList = implode(', ', $productErrors);

                                $errorCounts += count($productErrors);
                                if ($errorCounts > 3) {
                                    cleanupAndRedirect("Many fields are missing.", 'error');
                                }

                                $htmlOutput .= "Product {$productName} - {$errorList} {$productErrorSupportString} \n";
                            }
                        }

                        $finalError .= $htmlOutput;
                    }
                    if ($errorCounts > 3) {
                        cleanupAndRedirect("Many fields are missing.", 'error');
                    }
                    cleanupAndRedirect(trim($finalError), 'error');
                }


                $jsonData['document']['data'][0]['File'] = $pdfBase64;

                // Create new JSON file with unique name
                $newJsonFilePath = $jsonUploadDir . $jsonUniqueName;

                $jsonDataStr = json_encode($jsonData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                if (file_put_contents($newJsonFilePath, $jsonDataStr) !== false) {
                    // Insert JSON data into database
                    $jsonDataEscaped = mysqli_real_escape_string($con, $jsonDataStr);

                    $overallStatus = false;
                    $response = '';
                    $msg = 'Something went wrong.';
                    $overalStatusNuber = 0;

                    $OAuthResponse = generateOAuthApi();
                    $responseArr = json_decode($OAuthResponse);
                    $response = json_encode($responseArr);
                    if (isset($invoiceArr->responseCode) && $responseArr->responseCode != 200) {
                        $responseCode = $responseArr->responseCode ?? 'N/A';
                        $msg = $responseArr->responseText ?? 'Something went wrong.';
                    } else {
                        $OAuthToken = $responseArr->accessToken->access_token;
                        $invoiceResponse = invoiceApi($jsonDataStr, $OAuthToken);
                        $invoiceArr = json_decode($invoiceResponse);
                        $response = json_encode($invoiceArr);
                        if (!empty($invoiceArr)) {
                            if (isset($invoiceArr->responseCode) && $invoiceArr->responseCode !== 'IV0000') {
                                if ($invoiceArr->responseCode == 'IV0030') {
                                    $overalStatusNuber = 2;
                                }
                                $responseCode = $invoiceArr->responseCode ?? 'N/A';
                                $msg = $invoiceArr->responseText ?? 'Something went wrong.';
                            } else {
                                $responseCode = $invoiceArr->responseCode ?? 'IV0000';
                                $msg = $invoiceArr->responseText ?? 'SuSuccessfully Invoice Uploaded';
                                $overallStatus = true;
                                $overalStatusNuber = 1;
                            }
                        } else {
                            cleanupAndRedirect('No Response from the API.', 'error');
                        }
                    }

                    $sql = "INSERT INTO `uploadfiles` (`json_file`, `pdf_file`, `response`, `status`, `vendor_code`, `invoice_number`, `invoice_date`, `po_number`, `delivery_code`) VALUES ('$jsonUniqueName', '$pdfUniqueName', '$response', $overalStatusNuber, '$vendorCode', '$invoiceNumber', '$invoiceDate', '$PONumber', '$deliveryCode')";
                    $runsql = mysqli_query($con, $sql);

                    if (!$overallStatus) {
                        cleanupAndRedirect($msg, 'error');
                    }

                    if ($runsql) {
                        cleanupAndRedirect("Files have been uploaded successfully.", 'success');
                    } else {
                        cleanupAndRedirect("Error uploading files to the database! Try again.", 'error');
                    }

                } else {
                    cleanupAndRedirect("Error creating JSON file.", 'error');
                }
            } else {
                cleanupAndRedirect("The JSON structure is not as expected.", 'error');
            }
        } else {
            cleanupAndRedirect("The JSON file is not valid: " . json_last_error_msg(), 'error');
        }
    } else {
        cleanupAndRedirect("Error: File upload failed.", 'error');
    }
    mysqli_close($con);
}

if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $sql = "SELECT json_file, pdf_file FROM uploadfiles WHERE id = $id";
    $result = mysqli_query($con, $sql);
    $file = mysqli_fetch_assoc($result);

    if ($file) {
        $timestamp = time();

        if (isset($_FILES['json_file']) && $_FILES['json_file']['error'] == UPLOAD_ERR_OK) {
            $jsonuploadDir = 'uploads/json/';
            $jsonFile = $_FILES['json_file'];
            $jsonFileName = basename($jsonFile['name']);
            $jsonFileExtension = strtolower(pathinfo($jsonFileName, PATHINFO_EXTENSION));
            $jsonFileName = $timestamp . '.' . $jsonFileExtension;
            $jsonFilePath = $jsonuploadDir . $jsonFileName;

            $oldJsonFilePath = $jsonuploadDir . $file['json_file'];
            if (file_exists($oldJsonFilePath)) {
                unlink($oldJsonFilePath);
            }
            move_uploaded_file($jsonFile['tmp_name'], $jsonFilePath);
        } else {
            $jsonFileName = $file['json_file'];
        }
        if (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] == UPLOAD_ERR_OK) {
            $pdfuploadDir = 'uploads/pdf/';
            $pdfFile = $_FILES['pdf_file'];
            $pdfFileName = basename($pdfFile['name']);
            $pdfFileExtension = strtolower(pathinfo($pdfFileName, PATHINFO_EXTENSION));
            $pdfFileName = $timestamp . '.' . $pdfFileExtension;
            $pdfFilePath = $pdfuploadDir . $pdfFileName;

            $oldPdfFilePath = $pdfuploadDir . $file['pdf_file'];
            if (file_exists($oldPdfFilePath)) {
                unlink($oldPdfFilePath);
            }
            move_uploaded_file($pdfFile['tmp_name'], $pdfFilePath);
        } else {
            $pdfFileName = $file['pdf_file'];
        }
        $sql = "UPDATE uploadfiles SET json_file = '$jsonFileName', pdf_file = '$pdfFileName' WHERE id = $id";
        if (mysqli_query($con, $sql)) {
            $_SESSION['sucessmessages'][] = "Files have been updated successfully";
            header('Location: list.php');
        } else {
            $_SESSION['errormessages'][] = "Error updating files in the database! Try again.";
            header('Location: editfile.php');
        }
    } else {
        $_SESSION['errormessages'][] = "Files not found in the database! Try again.";
        header('Location: editfile.php');
    }

    mysqli_close($con);
    header('Location: list.php');
    exit();
}

if (isset($_POST['update_app_env'])) {
    $optionKeys = [
        'oauth_sandbox' => 'oauth',
        'invoice_sandbox' => 'invoice',
        'cancel_sandbox' => 'cancel'
    ];

    $errorMessages = [
        'oauth' => 'OAuth Endpoint',
        'invoice' => 'Invoice Endpoint',
        'cancel' => 'Cancel Endpoint',
        'client_id' => 'Client ID',
        'client_secret' => 'Client Secret',
        'username' => 'Username',
        'password' => 'Password'
    ];

    $validationErrors = [];

    $requiredKeys = ['client_id', 'client_secret', 'username', 'password'];

    foreach ($requiredKeys as $key) {
        if (empty($_POST[$key])) {
            $validationErrors[] = $errorMessages[$key];
        }
    }

    if (!empty($validationErrors)) {
        $finalError = '';
        $errorCounts = 0;

        if (!empty($validationErrors)) {
            $errorCounts += count($validationErrors);
            $errorSupportString = (count($validationErrors) > 1) ? 'are Required.' : 'is Required.';
            $finalError .= implode(', ', $validationErrors) . ' ' . $errorSupportString . "\n";
        }

        cleanupAndRedirectToEnv(trim($finalError), 'error');
    }

    $envError = [];

    if ($_POST['environment'] == 0) {
        foreach ($optionKeys as $sandboxKey => $liveKey) {
            if (empty($_POST[$sandboxKey])) {
                $envError[] = $errorMessages[$liveKey];
            }
        }
        $env = "Sandbox";
    } else {
        foreach ($optionKeys as $sandboxKey => $liveKey) {
            if (empty($_POST[$liveKey])) {
                $envError[] = $errorMessages[$liveKey];
            }
        }
        $env = "Production";
    }

    if (!empty($envError)) {
        $finalEnvError = '';
        $errorEnvCounts = 0;

        if (!empty($envError)) {
            $errorEnvCounts += count($envError);
            $finalEnvError .= implode(', ', $envError);
        }

        cleanupAndRedirectToEnv("Unable to switch $env due to missing of " . trim($finalEnvError), 'error');
    }
    $adminID = $_SESSION['id'];
    extract($_POST);
    $updateSql = "UPDATE `app_credentials` SET `oauth_sandbox` = '$oauth_sandbox', `invoice_sandbox` = '$invoice_sandbox', `cancel_sandbox` = '$cancel_sandbox', `oauth` = '$oauth', `invoice` = '$invoice', `cancel` = '$cancel', `client_id` = '$client_id', `client_secret` = '$client_secret', `username` = '$username', `password` = '$password', `environment` = '$environment' WHERE `admin_id` = '$adminID';";
    $updateQuery = mysqli_query($con, $updateSql);
    if($updateQuery){
        cleanupAndRedirectToEnv("Environment Updated Successfuly", 'success');
    }else{
        cleanupAndRedirectToEnv("Error: ".mysqli_error($con), 'error');
    }
}
?>