<?php function csrf_token() { return $GLOBALS['_SESSION']['csrf'] ??= bin2hex(random_bytes(32)); } // use $_SESSION in real file

