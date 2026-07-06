<?php
session_start();
session_unset();
session_destroy();
session_start();
$_SESSION['success'] = "ออกจากระบบเรียบร้อยแล้ว";
header("Location: login.php");
exit;
?>
