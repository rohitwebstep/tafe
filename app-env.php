<title>App Environment</title>
<?php
include "header.php";
include "connection.php";
include "sidebar.php";
$userID = $_SESSION['id'];
$query = mysqli_query($con, "SELECT * FROM `app_credentials` WHERE `id` = '$userID'");
if ($query && mysqli_num_rows($query) > 0) {
    $userInfo = mysqli_fetch_assoc($query);
}

?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Upload Files</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
                <li class="breadcrumb-item active">Upload Files</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->
    <section class="section">
        <div class="row">
            <div class="col-lg-12">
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
                <div class="card">
                    <div class="card-body mt-3">
                        <div class="d-flex justify-content-between">
                            <h5 class="card-title w-50">Upload your files here!</h5>
                            <?php
                            // Check for success messages
                            if (isset($_SESSION['success_messages']) && !empty($_SESSION['success_messages'])) {
                                foreach ($_SESSION['success_messages'] as $message) {
                                    echo '<div class="alert alert-success"><strong>' . htmlspecialchars($message) . '</strong></div>';
                                }
                                // Clear success messages after displaying
                                unset($_SESSION['success_messages']);
                            }
                            // Check for error messages
                            if (isset($_SESSION['error_messages']) && !empty($_SESSION['error_messages'])) {
                                foreach ($_SESSION['error_messages'] as $message) {
                                    echo '<div class="alert alert-danger"><strong>' . htmlspecialchars($message) . '</strong></div>';
                                }
                                // Clear error messages after displaying
                                unset($_SESSION['error_messages']);
                            }
                            ?>
                        </div>
                        <form class="row g-3" action="action.php" enctype="multipart/form-data" method="post">
                            <div class="col-md-6">
                                <h5>Sandbox</h5>
                                <div class="mb-3">
                                    <label for="oauth_sandbox" class="form-label">OAuth Sandbox</label>
                                    <input class="form-control" type="text" id="oauth_sandbox" name="oauth_sandbox"
                                        value="<?php echo $userInfo['oauth_sandbox'] ?? ''?>" >
                                </div>
                                <div class="mb-3">
                                    <label for="invoice_sandbox" class="form-label">Invoice Sandbox</label>
                                    <input class="form-control" type="text" id="invoice_sandbox" name="invoice_sandbox"
                                    value="<?php echo $userInfo['invoice_sandbox'] ?? ''?>" >
                                </div>
                                <div class="mb-3">
                                    <label for="cancel_sandbox" class="form-label">Cancel Sandbox</label>
                                    <input class="form-control" type="text" id="cancel_sandbox" name="cancel_sandbox"
                                    value="<?php echo $userInfo['cancel_sandbox'] ?? ''?>" >
                                </div>
                            </div>

                            <div class="col-md-6">
                                <h5>Production</h5>
                                <div class="mb-3">
                                    <label for="oauth" class="form-label">OAuth</label>
                                    <input class="form-control" type="text" id="oauth" name="oauth" value="<?php echo $userInfo['oauth'] ?? ''?>" >
                                </div>
                                <div class="mb-3">
                                    <label for="invoice" class="form-label">Invoice</label>
                                    <input class="form-control" type="text" id="invoice" name="invoice" value="<?php echo $userInfo['invoice'] ?? ''?>" >
                                </div>
                                <div class="mb-3">
                                    <label for="cancel" class="form-label">Cancel</label>
                                    <input class="form-control" type="text" id="cancel" name="cancel" value="<?php echo $userInfo['cancel'] ?? ''?>" >
                                </div>
                            </div>
                            <hr>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="client_id" class="form-label">Client ID</label>
                                    <input class="form-control" type="text" id="client_id" name="client_id"  value="<?php echo $userInfo['client_id'] ?? ''?>" >
                                </div>
                                <div class="mb-3">
                                    <label for="client_secret" class="form-label">Client Secret</label>
                                    <input class="form-control" type="text" id="client_secret" name="client_secret"  value="<?php echo $userInfo['client_secret'] ?? ''?>" >
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="username" class="form-label">Username</label>
                                    <input class="form-control" type="text" id="username" name="username"  value="<?php echo $userInfo['username'] ?? ''?>" >
                                </div>
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input class="form-control" type="password" id="password" name="password" value="<?php echo $userInfo['password'] ?? ''?>" >
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="environment" class="form-label">Environment</label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="environment" id="sandbox"
                                                value="0"  <?php echo $userInfo['environment'] == 0 ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="sandbox">Sandbox</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="environment"
                                                id="production" value="1"  <?php echo $userInfo['environment'] == 1 ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="production">Production</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn btn-primary" name="update_app_env">Submit</button>
                                <button type="reset" class="btn btn-secondary">Reset</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </section>
</main><!-- End #main -->
<?php
include "footer.php";
?>