<?php
    $hostname = gethostbyaddr($_SERVER['REMOTE_ADDR']);
    //echo $hostname;
	echo getenv("SERVER_NAME");

?>