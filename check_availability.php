<?php 
require_once("includes/config.php");

// Check if email is provided
if (!empty($_POST["emailid"])) {
    $email = $_POST["emailid"];

    // Validate email format
    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        echo "<div class='alert alert-danger py-2 px-3 mb-2'>
                <i class='fa fa-exclamation-circle'></i> 
                Please enter a valid email address.
              </div>";
        echo "<script>$('#submit').prop('disabled', true);</script>";
    } else {
        // Check if email exists in the database
        $sql = "SELECT EmailId FROM students WHERE EmailId=:email";
        $query = $dbh->prepare($sql);
        $query->bindParam(':email', $email, PDO::PARAM_STR);
        $query->execute();
        $results = $query->fetchAll(PDO::FETCH_OBJ);

        if ($query->rowCount() > 0) {
            // Email already exists
            echo "<div class='alert alert-danger py-2 px-3 mb-2'>
                    <i class='fa fa-times-circle'></i> 
                    This email is already registered. Try another.
                  </div>";
            echo "<script>$('#submit').prop('disabled', true);</script>";
        } else {
            // Email is available
            echo "<div class='alert alert-success py-2 px-3 mb-2'>
                    <i class='fa fa-check-circle'></i> 
                    Email is available for registration.
                  </div>";
            echo "<script>$('#submit').prop('disabled', false);</script>";
        }
    }
}
?>
