<?php

//// this the section for logout
session_start();
session_unset();
session_destroy();
header("Location: signin.php");
exit();
?>