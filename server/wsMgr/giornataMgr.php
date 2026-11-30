<?php
	require_once '../config.php';
	
	class giornataMgr
	{
		public function registraOrario($idUtente, $turno, $ora)
		{
			global $link;
			$data = date('Y-m-d');
			
			$cols = array('EM'=>'entrata_mattino', 'UM'=>'uscita_mattino',
							'PI'=>'pausa_inizio','PF'=>'pausa_fine',
							'EP'=>'entrata_pomeriggio','UP'=>'uscita_pomeriggio');
			
			$colonna = $cols[$turno];
			
			$idGiornata = getIdGiornata($idUtente, $data);
			
			if($idGiornata)
			{
				$sql = "UPDATE giornate SET $colonna = '$ora' WHERE id = $idGiornata";
			}
			else
			{
				$sql = "INSERT INTO giornate (giorno, $colonna, idUtente) VALUES ('$data', '$ora', $idUtente)";
			}
			
			$query = mysqli_query($link, $sql);
			return $query;
		}
		
		public function registraGiornata($idUtente, $giornata)
		{
			global $link;
			$data = date('Y-m-d');
			$em = $giornata['entrata_mattino'];
			$um = $giornata['uscita_mattino'];
			$pi = $giornata['pausa_inizio'];
			$pf = $giornata['pausa_fine'];
			$ep = $giornata['entrata_pomeriggio'];
			$up = $giornata['uscita_pomeriggio'];
			
			$idGiornata = $giornata['id'];
						
			if($idGiornata['id'] > 0)
			{
				$sql =	"UPDATE giornate SET entrata_mattino = '$em', uscita_mattino = '$um',
						pausa_inizio = '$pi', pausa_fine = '$pf', entrata_pomeriggio = '$ep', uscita_pomeriggio = '$up' WHERE id = $idGiornata ";
			}
			else
			{
				$sql = "INSERT INTO giornate (idUtente, entrata_mattino, uscita_mattino, pausa_inizio, pausa_fine, entrata_pomeriggio, uscita_pomeriggio)
						VALUES ($idUtente, '$em','$um','$pi','$pf','$ep','$up')";
			}
			
			$query = mysqli_query($link, $sql);
			return $query;
		}
		
		public function entrata($idUtente, $ora)
		{
			global $link;
			
			// salvo la presenza nella data odierna
			$data = date('Y-m-d');
			
			
			// non mi serve perche ho cambiato il timpo della colonna
			// da time a varchar(6)
			$mattino = date('H', strtotime($ora)) < 14 ? true : false;
			
			$colonna = $mattino ? 'entrata_mattino' : 'entrata_pomeriggio';
			$idGiornata = getIdGiornata($idUtente, $data);
			
			if($idGiornata)
			{
				$sql = "UPDATE giornate SET ".$colonna." = '$ora' WHERE giorno = '$data' AND idUtente = $idUtente";
			}
			else
			{
				
			}

			$query = mysqli_query($link, $sql);
			
			return $query;
		}
		
		// registra l'entrata nell'ora attuale
		public function entrataCurrent($idUtente)
		{
			$ora = date('H:i');
			$data = date('Y-m-d');
			
		}
		
		public function uscita($idUtente, $ora)
		{
			global $link;
			
			// salvo la presenza nella data odierna
			$data = date('Y-m-d');
			
			
			// non mi serve perche ho cambiato il timpo della colonna
			// da time a varchar(6)
			$mattino = date('H', strtotime($ora)) < 14 ? true : false;
			
			$colonna = $mattino ? 'uscita_mattino' : 'uscita_pomeriggio';
			$idGiornata = getIdGiornata($idUtente, $data);
			
			if($idGiornata)
			{
				$sql = "UPDATE giornate SET ".$colonna." = '$ora' WHERE giorno = '$data' AND idUtente = $idUtente";
			}
			else
			{
				$sql = "INSERT INTO giornate (giorno, ".$colonna.", idUtente) VALUES ('$data', '$ora', $idUtente)";
			}

			$query = mysqli_query($link, $sql);
			
			return $query;
		}
		
		public function getGiornata($idUtente, $giorno)
		{
			global $link;
			
			$sql = "SELECT * FROM giornate WHERE idUtente = $idUtente AND giorno = '$giorno'";
			$query = mysqli_query($link, $sql);
			
			$giornata = mysqli_fetch_assoc($query);
			
			return array($giornata);
		}
		
		public function getGiornate($idUtente)
		{
			global $link;
			
			$sql = "SELECT * FROM giornate WHERE idUtente = $idUtente AND (
					entrata_mattino != '' OR uscita_mattino != '' 
					OR pausa_inizio != '' OR pausa_fine != '' 
					OR entrata_pomeriggio != '' OR uscita_pomeriggio != '')";
					
			$sql = "SELECT * FROM giornate WHERE idUtente = $idUtente ORDER BY giorno ASC";
			$query = mysqli_query($link, $sql);
			
			$giornate = mysqli_fetch_all($query, MYSQLI_ASSOC);
			
			return $giornate;
		}
		
		public function getNumOfHours($giorno)
		{
			
		}
		
		public function getTotalNumOfHours($idUtente)
		{
			$giornate = $this->getGiornate($idUtente);
			$ore_mattino = 0;
			$ore_pomeriggio = 0;
			$ore_totali = 0;
			
			foreach($giornate as $g)
			{
				$em = $g['entrata_mattino'] ? $g['entrata_mattino'] : 0;
				$um = $g['uscita_mattino'] && $em != 0 ? $g['uscita_mattino'] : $em;
				
				$ore_mattino += round((strtotime($um) - strtotime($em))/60/60, 2);
				
				$ep = $g['entrata_pomeriggio'] ? $g['entrata_pomeriggio'] : 0;
				$up = $g['uscita_pomeriggio'] && $ep != 0 ? $g['uscita_pomeriggio'] : $ep;
				
				$ore_pomeriggio += round((strtotime($up) - strtotime($ep))/60/60, 2);
			}
			
			$ore_totali += round(($ore_mattino + $ore_pomeriggio), 2);
			
			return array('mattino'=>$ore_mattino, 'pomeriggio'=>$ore_pomeriggio, 'totale'=>$ore_totali);
		}
	}