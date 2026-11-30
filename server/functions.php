<?php 
	// crea una password random
	function createPassword()
	{
		// solo lettere minuscole... molto semplice
		$alfabeto = 'abcdefghijklmnopqrstuvwxyz123456789';
		
		$lun = strlen($alfabeto) - 1;
		$pass = array();
		
		for($i = 0; $i < 8; $i++)
		{
			$t = rand(0, $lun);
			$pass[] = $alfabeto[$t];
		}
		
		$pass = implode('', $pass); 
		return $pass;
	}
	
	// scrive la password su database
	function writePassword($username, $password, $codifica = true)
	{
		global $link;
		
		$en = $codifica ? encryptPassword($password) : $password;
		 
		$sql = "UPDATE utenti SET password = '$en' WHERE username = '$username'";
		$query = mysqli_query($link, $sql);
		
		return mysqli_affected_rows($link) == 0 ? false : true;
	}
	
	// codifica la password
	function encryptPassword($pass)
	{
		$tmpP = password_hash($pass, PASSWORD_BCRYPT);
		return $tmpP;
	}
	
	function checkPassword($username, $password)
	{
		global $link;
		$sql = "SELECT password FROM utenti WHERE username = '$username'";
		$query = mysqli_query($link, $sql);
		
		$pass = mysqli_fetch_assoc($query);
		$pass = $pass['password'];
		
		return password_verify($password, $pass);	
	}
	
	function check_user($headers)
	{
		// print json_encode($headers);
		// exit();
	}
	
	
	function sendMessage($esito, $messaggio)
	{
		print json_encode(array("success"=>$esito, "messaggio"=>$messaggio));
		exit();
	}
	
	function sendData($dati)
	{
		print json_encode(array("success"=>true, "dati"=>$dati));
		exit();
	}
	
	function checkEsito($esito, $mSuccess = "Operazione andata a buon fine", $mError = "Si è verficato un errore")
	{
		$messaggio =  $esito ? $mSuccess : $mError;
		sendMessage($esito, $messaggio);
	}
	
	function getIdGiornata($idUtente, $giorno)
	{
		global $link;
		
		$sql = "SELECT id from giornate WHERE giorno = '$giorno' AND idUtente = $idUtente";
		$query = mysqli_query($link, $sql);
		
		$row = mysqli_fetch_assoc($query);
		$id = $row['id'];
		
		return $id;
	}