<?php

require_once "../../helpers/auth.php";

logout();

header("Location: ../../auth/login.php");
exit;
