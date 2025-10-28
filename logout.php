<?php
session_start();

session_unset();
session_destroy();

header("location: /ram/loginSystem/login.php/");
exit;
?>
    <?php include 'partial/_footer.php'; ?>
