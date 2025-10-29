<?php
include('connection.php');
$id = $_GET['id'];

$sql = "SELECT json_file, pdf_file FROM uploadfiles WHERE id = $id";
$result = mysqli_query($con, $sql);
$file = mysqli_fetch_assoc($result);

if ($file) {
    $jsonFilePath = 'uploads/json/' . $file['json_file'];
    $pdfFilePath = 'uploads/pdf/' . $file['pdf_file'];
    
    if (file_exists($jsonFilePath)) {
        unlink($jsonFilePath);
    }

    if (file_exists($pdfFilePath)) {
        unlink($pdfFilePath);
    }
    
    $sql = "DELETE FROM uploadfiles WHERE id = $id";
    if (mysqli_query($con, $sql)) {
        $_SESSION['sucessmessages'][] = "Files have been deleted successfully";
    } else {
        $_SESSION['errormessages'][] = "Error deleting files from the database! Try again.";
    }
} else {
    $_SESSION['errormessages'][] = "Files not found in the database! Try again.";
}

header("location:list.php");