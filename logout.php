<?php
ob_start();
session_start();
session_destroy();
setcookie("lelang", "", time() - 1, "/");
ob_end_clean();
header("Location: index.php?info=logout");
exit;
