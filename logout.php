<?php
/**
 * Logout - Encerra sessão e redireciona
 */
require_once 'config/session.php';

fazerLogout();
header('Location: index.php?erro=logout');
exit();
?>