<?php
include "header.php";
include "sidebar.php";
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
                            <div class="col-12">
                                <label for="inputNumber" class="col-sm-2 col-form-label">JSON File </label>
                                <input class="form-control" type="file" id="formFile" name="json_file" accept=".json"
                                    required>
                            </div>
                            <div class="col-12">
                                <label for="inputNumber" class="col-sm-2 col-form-label">PDF File</label>
                                <input class="form-control" type="file" id="formFile" name="pdf_file" accept=".pdf"
                                    required>
                            </div>
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary" name="upload">Submit</button>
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