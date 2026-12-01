<?php
	require_once '../config.php'; // ci sono tutti i manager
	
	$Mgr = new Mgr();
	
	if($_SERVER['REQUEST_METHOD'] == 'GET')
	{
		$dati = filter_input_array(INPUT_GET);
		
		switch($dati['action'])
		{
			case '':
			break;
			
			default:
				sendMessage(false, "action errata o non disponibile");
			break;
		}
	}
	else if ($_SERVER['REQUEST_METHOD'] == 'POST')
	{
		$dati = filter_input_array(INPUT_POST);
		
		switch($dati['action'])
		{
			case '':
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