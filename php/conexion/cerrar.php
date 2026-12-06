<?php
session_start();
session_unset();
session_destroy();
header('Location: ../../formularios/login.html');
exit;