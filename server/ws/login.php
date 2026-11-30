<?php
	require_once '../config.php'; // ci sono tutti i manager
	
	$userMgr = new userMgr();
	//verifico autenticazione utente
	if (($user_data = check_user(apache_request_headers())) === false)
	{
	 	
	}


	header('Content-Type: text/json');
	
	// al momento non ho bisogno della parte get
	
	// if($_SERVER['REQUEST_METHOD'] == 'GET')
	// {
	// 	$dati = filter_input_array(INPUT_GET);
		
	// 	switch($dati['action'])
	// 	{
	// 		case '':
	// 		break;
			
	// 		default:
	// 			sendMessage(false, "action errata o non disponibile");
	// 		break;
	// 	}
	// }
	
	if ($_SERVER['REQUEST_METHOD'] == 'POST')
	{
		$dati = filter_input_array(INPUT_POST);
		
		switch($dati['action'])
		{
			
			case 'login':
				
				if(!isset($dati['username']) || !$dati['username'] || !isset($dati['password']) || !$dati['password'])
				{
					sendMessage(false, 'Dati mancanti');
				}
				
				$username = $dati['username'];
				$password = $dati['password'];
				
				
				$user = $userMgr->login($username, $password);
				
				if($user)
				{
					sendData($user);
				}
				else
				{
					sendMessage(false, 'Username o password errati');
				}
			break;
			
			default:
				sendMessage(false, "action errata o non disponibile");
			break;
		}
	}
	else
	{
		sendMessage(false, 'Al momento il server non supporta questo tipo di richiesta');
	}