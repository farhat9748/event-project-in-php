<?php
session_start();
session_unset();
session_destroy();
header("Location: /event/index.php");
exit();