<?php
session_start();
session_unset();
session_destroy();
header('Location: ../../formularios/autorizacion/login.html');
exit;