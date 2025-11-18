<?php
session_start();
session_unset();
session_destroy();
header("Location: ../html/connexion.html");
exit;
?>
