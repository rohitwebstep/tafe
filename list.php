<?php
include "header.php";
include "sidebar.php";
?>

<main id="main" class="main">

    <div class="pagetitle">


        <div id="main-nav-div">
            <h1>All Files</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
                    <li class="breadcrumb-item">Display Files</li>

                </ol>
            </nav>
            <?php

            // Check for success messages
            if (isset($_SESSION['success_messages']) && !empty($_SESSION['success_messages'])) {
                foreach ($_SESSION['success_messages'] as $message) {
                    echo '<div class="alert alert-success alert-to-be-remove"><strong>' . htmlspecialchars($message) . '</strong></div>';
                }
                // Clear success messages after displaying
                unset($_SESSION['success_messages']);
            }

            // Check for error messages
            if (isset($_SESSION['error_messages']) && !empty($_SESSION['error_messages'])) {
                foreach ($_SESSION['error_messages'] as $message) {
                    echo '<div class="alert alert-danger alert-to-be-remove"><strong>' . htmlspecialchars($message) . '</strong></div>';
                }
                // Clear error messages after displaying
                unset($_SESSION['error_messages']);
            }
            ?>
        </div>

    </div>
    <?php
    if (isset($_SESSION['sucessmessages']) && count($_SESSION['sucessmessages']) > 0) {

        foreach ($_SESSION['sucessmessages'] as $sucessmessages) {
            echo '<div style="color:green;">' . htmlspecialchars($sucessmessages) . '</div>';
        }

        $_SESSION['sucessmessages'] = [];
    }
    if (isset($_SESSION['errormessages']) && count($_SESSION['errormessages']) > 0) {

        foreach ($_SESSION['errormessages'] as $errormessages) {
            echo '<div style="color:red;">' . htmlspecialchars($errormessages) . '</div>';
        }

        $_SESSION['errormessages'] = [];
    }
    ?>
    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <table class="table datatable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>View</th>
                                    <th>Status</th>
                                    <th>View JSON</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql = "SELECT * FROM uploadfiles";
                                $result = mysqli_query($con, $sql);
                                $x = 1;
                                if (mysqli_num_rows($result) > 0) {
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        ?>
                                        <tr>
                                            <td><?php echo $x ?></td>
                                            <td>
                                                <a href="uploads/json/<?php echo $row['json_file']; ?>" target="_blank">View
                                                    JSON</a> ||
                                                <a href="uploads/pdf/<?php echo $row['pdf_file']; ?>" target="_blank">View
                                                    PDF</a>
                                            </td>
                                            <td>
                                                <?php
                                                switch ($row['status']) {
                                                    case 0:
                                                        echo 'Failed';
                                                        break;
                                                    case 1:
                                                        echo 'Sent';
                                                        break;
                                                    case 2:
                                                        echo 'Already Exist';
                                                        break;
                                                    case 3:
                                                        echo 'Cancelled';
                                                        break;
                                                    default:
                                                        echo 'Unknown Status';
                                                        break;
                                                }
                                                ?>
                                            </td>
                                            <td><button class="btn btn-dark apiRequestBtn" data-api-request="view-response-json" data-request-id="<?php echo $row['id']; ?>">View Response</button></td>
                                            <td>
                                                <?php
                                                $requestID = $row['id'];
                                                switch ($row['status']) {
                                                    case 0:
                                                        echo 'Failed';
                                                        break;
                                                    case 1:
                                                        echo '<button class="btn btn-danger apiRequestBtn" data-api-request="cancel" data-request-id="' . $requestID . '">Cancel</button>';
                                                        break;
                                                    case 2:
                                                        echo 'No Action';
                                                        break;
                                                    case 3:
                                                        echo 'No Action';
                                                        break;
                                                    default:
                                                        echo 'Unknown Status';
                                                        break;
                                                }
                                                ?>
                                            </td>
                                        </tr>
                                        <?php
                                        $x++;
                                    }
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="response-show-modal" tabindex="-1" role="dialog" aria-labelledby="response-show-modalTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLongTitle">JSON Response</h5>
                    </div>
                    <div class="modal-body"></div>
                </div>
            </div>
        </div>
    </section>

</main>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>

    function showLoader() {
        // Create and style the loader if it doesn't already exist
        if ($('#loader').length === 0) {
            $('body').append(`
                <div id="loader" style="
                    position: fixed;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    background: rgba(0, 0, 0, 0.5);
                    z-index: 1050;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                ">
                    <div style="
                        border: 8px solid #f3f3f3;
                        border-top: 8px solid #3498db;
                        border-radius: 50%;
                        width: 50px;
                        height: 50px;
                        animation: spin 1s linear infinite;
                    "></div>
                </div>
                <div id="blur-background" style="
                    position: fixed;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    background: rgba(0, 0, 0, 0.5);
                    filter: blur(4px);
                    pointer-events: none;
                    z-index: 1049;
                "></div>
            `);
        } else {
            $('#loader').show();
            $('#blur-background').show();
        }
    }

    // Function to hide the loader
    function hideLoader() {
        $('#loader').fadeOut(500, function () {
            $(this).remove();
        });
        $('#blur-background').fadeOut(500, function () {
            $(this).remove();
        });
    }

    function showAlert(type, message) {
        // Define the Bootstrap alert class based on type
        var alertClass = "";
        switch (type) {
            case "success":
                alertClass = "alert-success";
                break;
            case "danger":
                alertClass = "alert-danger";
                break;
            case "info":
                alertClass = "alert-info";
                break;
            default:
                console.error("Invalid alert type");
                return;
        }

        // Create the alert HTML
        var alertHtml = `
                <div id="alert-message" class="alert ${alertClass} alert-dismissible fade show" role="alert">
                    <strong>${message}</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            `;

        // Insert the alert into the container and remove it after 3 seconds
        $("#main-nav-div").append(alertHtml);

        // Automatically remove the alert after 3 seconds
        setTimeout(function () {
            $("#alert-message").fadeOut(500, function () {
                $(this).remove();
                location.reload();
            });
        }, 5000);
    }
    $(".alert-to-be-remove").each(function () {
        $(this).delay(5000).fadeOut(500, function () {
            $(this).remove();
        });
    });
    $(document).ready(function () {
        $('.apiRequestBtn').on('click', function () {
            var apiRequest = $(this).data('api-request');
            var requestID = $(this).data('request-id');

            if(apiRequest !== 'view-response-json'){
                showLoader();
            }

            $.ajax({
                url: 'ajax.php',
                type: 'POST',
                dataType: 'json',
                data: {
                    'function': 'apiRequest',
                    'apiRequest': apiRequest,
                    'requestID': requestID
                },
                success: function (response) {
                    console.log(response);
                    if (response.status) {
                        if(response.function == 'cancel'){
                            showAlert("success", response.msg);
                        }else if(response.function == 'view-response-json'){
                            console.log(response.json_response);

                            var jsonData = JSON.stringify(response.json_response, null, 2);
                            $('.modal-body').text(jsonData);
                            $('#response-show-modal').modal('show')
                        }
                    } else {
                        showAlert("danger", response.msg);
                    }
                },
                error: function (xhr, status, error) {
                    hideLoader();
                    console.error('XHR:', xhr);
                    console.error('Status:', status);
                    console.error('Error:', error);
                },
                complete: function () {
                    hideLoader(); // Hide loader after AJAX request completes
                }
            });
        });

        <?php
        // Check for error messages
        if ((isset($_SESSION['error_messages']) && !empty($_SESSION['error_messages'])) || isset($_SESSION['success_messages']) && !empty($_SESSION['success_messages'])) { ?>

            // Fade out and remove alert messages after 5 seconds
            $(".alert").each(function () {
                $(this).delay(5000).fadeOut(500, function () {
                    $(this).remove();
                });
            });
        <?php }
        ?>
    });
</script>
<?php
include "footer.php";
?>