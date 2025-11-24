<?php

//// this the section for logout

///newddddd
session_start();
session_unset();
session_destroy();
header("Location: signin.php");
exit();
///one line comment
?>