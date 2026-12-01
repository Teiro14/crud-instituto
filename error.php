<?php
require_once "protect.php";
require_once "lib.php";
$title = "Error";
require "header.php";
?>
<h2 class="mt-5 mb-3">Invalid Request</h2>
<div class="alert alert-danger">Sorry, you've made an invalid request. Please <a href="index.php" class="alert-link">go back</a> and try again.</div>
<?php require "footer.php"; ?>
