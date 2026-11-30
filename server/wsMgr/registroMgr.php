<?php
	require_once '../config.php';
	
	class registroMgr
	{		
		public function getGiornata($idUtente, $id)
		{
			global $link;
			
			$sql = "SELECT * FROM giornate WHERE idUtente = $idUtente AND id = '$id'";
			$query = mysqli_query($link, $sql);
			
			$giornata = mysqli_fetch_assoc($query);
			
			return array($giornata);
		}
		
		public function getGiornataById($idUtente, $idGiornata)
		{
			global $link;
			
			$sql = "SELECT * FROM giornate WHERE idUtente = $idUtente AND id = $idGiornata";
			$query = mysqli_query($link, $sql);
			$giornate = mysqli_fetch_all($query, MYSQLI_ASSOC);
			
			return $giornate;
		}
		
		public function getGiornate($idUtente)
		{
			global $link;
			
			$sql = "SELECT * FROM giornate WHERE idUtente = $idUtente ORDER BY giorno DESC";
			$query = mysqli_query($link, $sql);
			
			$giornate = mysqli_fetch_all($query, MYSQLI_ASSOC);
			
			return $giornate;
		}
		
		public function registraGiornata($idUtente, $giornata)
		{
			global $link;
			$data = $giornata['giorno'];
			$em = $giornata['entrata_mattino'] ? $giornata['entrata_mattino'] : '';
			$um = $giornata['uscita_mattino'] ? $giornata['uscita_mattino'] : '';
			$pi = $giornata['pausa_inizio'] ? $giornata['pausa_inizio'] : '';
			$pf = $giornata['pausa_fine'] ? $giornata['pausa_fine'] : '';
			$ep = $giornata['entrata_pomeriggio'] ? $giornata['entrata_pomeriggio'] : '';
			$up = $giornata['uscita_pomeriggio'] ? $giornata['uscita_pomeriggio'] : '';
			
			$idGiornata = $giornata['id'];
						
			if($idGiornata['id'] > 0)
			{
				$sql =	"UPDATE giornate SET entrata_mattino = '$em', uscita_mattino = '$um',
						pausa_inizio = '$pi', pausa_fine = '$pf', entrata_pomeriggio = '$ep', uscita_pomeriggio = '$up' WHERE id = $idGiornata ";
			}
			else
			{
				$sql = "INSERT INTO giornate (idUtente, giorno, entrata_mattino, uscita_mattino, pausa_inizio, pausa_fine, entrata_pomeriggio, uscita_pomeriggio)
						VALUES ($idUtente, '$data','$em','$um','$pi','$pf','$ep','$up')";
			}
			
			$query = mysqli_query($link, $sql);
			return $query;
		}
		
		public function eliminaGiornata($idUtente, $id)
		{
			global $link;
			$sql = "DELETE FROM giornate WHERE id = $id";
			$query = mysqli_query($link, $sql);
			return $query;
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
				
				$ore_pomeriggio += round((strtotime($up) - strtotime($ep)) / 60/60, 2);
			}
			
			$ore_totali += round(($ore_mattino + $ore_pomeriggio), 2);
			
			return array('mattino'=>$ore_mattino, 'pomeriggio'=>$ore_pomeriggio, 'totale'=>$ore_totali);
		}
	}