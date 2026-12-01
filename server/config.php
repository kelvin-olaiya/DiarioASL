<?php
	require_once 'define.php';
	require_once 'firebase/php-jwt/src/JWT.php';
	require_once 'functions.php';
	
	
	
	// imposto il timezone
	date_default_timezone_set("Europe/Rome");
	
	$connectstr_dbhost = '127.0.0.1:49933';
	$connectstr_dbname = 'diario'; // andraQui getDBVersion
	$connectstr_dbusername = 'azure';
	$connectstr_dbpassword = '';

	// foreach ($_SERVER as $key => $value)
	// {
	//     if (strpos($key, "MYSQLCONNSTR_localdb") !== 0)
	// 	{
	//         continue;
	//     }
	    
	//     $connectstr_dbhost = preg_replace("/^.*Data Source=(.+?);.*$/", "\\1", $value);
	//     $connectstr_dbname = preg_replace("/^.*Database=(.+?);.*$/", "\\1", $value);
	//     $connectstr_dbusername = preg_replace("/^.*User Id=(.+?);.*$/", "\\1", $value);
	//     $connectstr_dbpassword = preg_replace("/^.*Password=(.+?)$/", "\\1", $value);
	// }
	
	// echo $connectstr_dbhost ."<br>";
	// echo $connectstr_dbusername."<br>";
	// echo $connectstr_dbpassword."<br>";
	// echo $connectstr_dbname;
	
	$link = mysqli_connect($connectstr_dbhost, $connectstr_dbusername, $connectstr_dbpassword,$connectstr_dbname);
	
	if (!$link)
	{
	    echo "Error: Unable to connect to MySQL." . PHP_EOL;
	    echo "Debugging errno: " . mysqli_connect_errno() . PHP_EOL;
	    echo "Debugging error: " . mysqli_connect_error() . PHP_EOL;
	    exit;
	}
	
	/*
		Include di tutti i manager disponibili
	*/
	
	header('Content-Type: application/json');
	
	require_once 'wsMgr/userMgr.php';
	require_once 'wsMgr/giornataMgr.php';
	require_once 'wsMgr/registroMgr.php';