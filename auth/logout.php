<?php

require_once "../helpers/auth.php";

logout();

header("Location: login.php");
exit;