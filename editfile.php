<?php
include('connection.php');
include "header.php";
include "sidebar.php";
$id = $_GET['id'];
$sql = "SELECT * FROM uploadfiles WHERE id='$id'";
$result = mysqli_query($con, $sql);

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

            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Upload your files here!</h5>

                        <!-- Vertical Form -->
                        <form class="row g-3" action="action.php" enctype="multipart/form-data" method="post">
                            <?php
                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                            ?>
                            <input type="hidden" name="id" value="<?php echo $id; ?>">
                                    <div class="col-12">
                                        <label for="inputNumber" class="col-sm-2 col-form-label">JSON File </label>
                                        <input class="form-control" type="file" id="formFile" name="json_file" accept=".json" >
                                        <label  class="col-sm-2 col-form-label"> View JSON File: </label>
                                        <a href="uploads/json/<?php echo $row['json_file']; ?>" target="_blank">View JSON File</a>
                                           
                                    </div>
                                    <div class="col-12">
                                        <label for="inputNumber" class="col-sm-2 col-form-label">PDF File</label>
                                        <input class="form-control" type="file" id="formFile" name="pdf_file" accept=".pdf" >
                                        <label  class="col-sm-2 col-form-label"> View PDF File: </label>
                                        <a href="uploads/pdf/<?php echo $row['pdf_file']; ?>" target="_blank">View PDF File</a>
                                    </div>
                                    <div class="text-center">
                                        <button type="submit" class="btn btn-primary" name="edit">Submit</button>
                                        <button type="reset" class="btn btn-secondary">Reset</button>
                                    </div>
                        </form><!-- Vertical Form -->
                <?php
                                }
                            }
                ?>
                    </div>
                </div>


            </div>
        </div>
    </section>

</main><!-- End #main -->



<?php
include "footer.php";
?>