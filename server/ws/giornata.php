<?php
	require_once '../config.php'; // ci sono tutti i manager
	
	$giornataMgr = new giornataMgr();
	
	if($_SERVER['REQUEST_METHOD'] == 'GET')
	{
		$dati = filter_input_array(INPUT_GET);
		
		switch($dati['action'])
		{
			case 'gth':
				$idUtente = 1;
				$ore = $giornataMgr->getTotalNumOfHours($idUtente);
				
				sendData($ore);
			break;
			
			case 'getGiornata':
				$giorno = date('Y-m-d');
				$idUtente = 1;
				
				$ris = $giornataMgr->getGiornata($idUtente, $giorno);
				
				sendData($ris);
			break;
			
			case 'getGiornate':
				$idUtente = 1;
				
				$ris = $giornataMgr->getGiornate($idUtente);
				
				sendData($ris);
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
			case 'registra':
				$idUtente = 1;
				/*
				 * $turni contiene i possibili turni:
				 *
				 * 	EM: EntrataMattino
				 * 	UM: UscitaMattino
				 * 	PI: PausaInizio
				 * 	PF: PausaFine
				 * 	EP: EntrataPomeriggio
				 * 	UP: UscitaPomeriggio
				 *
				 */
				$turni = array('EM', 'UM', 'PI', 'PF', 'EP', 'UP');
				
				
				$shift = '';
				if(!isset($_POST['turno']) || !$_POST['turno'] || !$_POST['turno'] > '')
				{
					sendMessage(false, "È necessario specificare un turno");
				}
				$shift = $_POST['turno'];
				
				if(!in_array(strtoupper($shift), $turni))
				{
					sendMessage(false, 'Il turno specificato non e corretto');
				}
				
				$ora = date('H:i');
				if(isset($_POST['ora']) && $_POST['ora'] && $_POST['ora'] != '00:00')
				{
					$ora = $_POST['ora'];
				}
				
				$esito = $giornataMgr->registraOrario($idUtente, $shift, $ora);
				checkEsito($esito, "Orario registrato correttamente");
			break;
			
			case 'registraGiornata':
			
				$idUtente = 1;
				if(!isset($_POST['giornata']))
				{
					sendMessage(false, 'Nessuna giornata da registrare');
				}
				$giornata = $_POST['giornata'];
				
				$esito = $giornataMgr->registraGiornata($idUtente, $giornata);
				checkEsito($esito, "Orario registrato correttamente");
			break;
			case 'entrata':
				$idUtente = 1;
				
				
				//$turno = $_POST['turno'];
				
				$esito = $giornataMgr->entrata($idUtente, $ora);
				
				if($esito)
				{
					sendMessage(true, "Entrata registrata");
				}
				else
				{
					sendMessage(false, 'Errore durante il salvataggio');
				}
			break;
			
			case 'uscita':
				$idUtente = 1;
				
				$ora = date('H:i');
				if(isset($_POST['ora']) && $_POST['ora'] && $_POST['ora'] != '00:00')
				{
					$ora = $_POST['ora'];
				}
				
				$esito = $giornataMgr->uscita($idUtente, $ora);
				
				if($esito)
				{
					sendMessage(true, "Uscita registrata");
				}
				else
				{
					sendMessage(false, 'Errore durante il salvataggio');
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