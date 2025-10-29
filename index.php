<?php
include "header.php";
include "sidebar.php";
?>
<main id="main" class="main">
  <div class="pagetitle">
    <h1>Dashboard</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
        <li class="breadcrumb-item active">Dashboard</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->
  <section class="section dashboard">
    <?php
    if (isset($_SESSION['email'])) {
      echo "<h1>Welcome, " . $_SESSION['email'] . "!</h1>";
    }
    if (isset($_SESSION['successmessages']) && count($_SESSION['successmessages']) > 0) {
      foreach ($_SESSION['successmessages'] as $successmessages) {
        echo '<div style="color:green;">' . htmlspecialchars($successmessages) . '</div>';
      }
      $_SESSION['successmessages'] = [];
    }
    if (isset($_SESSION['errormessages']) && count($_SESSION['errormessages']) > 0) {
      foreach ($_SESSION['errormessages'] as $errormessages) {
        echo '<div style="color:red;">' . htmlspecialchars($errormessages) . '</div>';
      }
      $_SESSION['errormessages'] = [];
    }
    ?>
  </section>
</main><!-- End #main -->
<?php
include "footer.php";
?>