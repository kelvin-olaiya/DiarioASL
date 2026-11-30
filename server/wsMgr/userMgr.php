<?php
	require_once '../config.php';
	
	class userMgr
	{
		public function login($username='', $password = '')
		{
			global $link;
			global $jwt;
			
			//echo print_r($jwt, 1);
			if(!checkPassword($username, $password))
			{
				return false;
			}
			
			$sql = "SELECT id, nome, cognome, CONCAT(nome,' ', cognome) as utente, username FROM utenti WHERE username = '$username'";
			$query = mysqli_query($link, $sql);
			$utente = mysqli_fetch_assoc($query);
			
			$utente['tk'] = $jwt->encode($utente, SECRET_KEY);
			
			return $utente;
		}
		
		// public function createUser($nome, $cognome, $username)
		// {
		// 	global $link;
		// 	// trova un modo per comunicare la password...
		// 	$sql = "INSERT INTO utenti (nome, cognome, username, password) VALUES ('$nome', '$cognome', '$username', 'prova123')";
		// 	$query = mysqli_query($link, $sql);
			
		// 	return mysqli_affected_rows($link);
		// }
	}
