<?php
	require_once '../config.php'; // ci sono tutti i manager
	
	$registroMgr = new registroMgr();
	
	if($_SERVER['REQUEST_METHOD'] == 'GET')
	{
		$dati = filter_input_array(INPUT_GET);
		
		switch($dati['action'])
		{
			case 'gth':
				$idUtente = 1;
				$ore = $registroMgr->getTotalNumOfHours($idUtente);
				
				sendData($ore);
			break;
			
			case 'getGiornate':
				$idUtente = 1;
				$dati = $registroMgr->getGiornate($idUtente);
				
				sendData($dati);
			break;
			
			case 'getGById':
				$idUtente = 1;
				
				if(!isset($_GET['id']) || !$_GET['id'])
				{
					//print json_encode($_GET);
					sendMessage(false, "Nessun id");
				}
				$id = $_GET['id'];
				
				$dati = $registroMgr->getGiornata($idUtente, $id);
				sendData($dati);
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
			case 'registraGiornata':
			
				$idUtente = 1;
				if(!isset($_POST['giornata']))
				{
					sendMessage(false, 'Nessuna giornata da registrare');
				}
				$giornata = $_POST['giornata'];
				
				$esito = $registroMgr->registraGiornata($idUtente, $giornata);
				checkEsito($esito, "Orario registrato correttamente");
			break;
			
			case 'eliminaGiornata':
				if(!isset($_POST['id']) || !$_POST['id'])
				{
					//print json_encode($_GET);
					sendMessage(false, "Nessun id");
				}
				$id = $_POST['id'];
				
				$esito = $registroMgr->eliminaGiornata($idUtente, $id);
				checkEsito($esito, "Giornata eliminata");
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