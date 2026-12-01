<?php
    
//     date_default_timezone_set("Europe/Rome");
//     $connectstr_dbhost = '127.0.0.1:49933';
// 	$connectstr_dbname = 'diario'; // andraQui getDBVersion
// 	$connectstr_dbusername = 'azure';
// 	$connectstr_dbpassword = '6#vWHD_$';

// 	// foreach ($_SERVER as $key => $value)
// 	// {
// 	//     if (strpos($key, "MYSQLCONNSTR_localdb") !== 0)
// 	// 	{
// 	//         continue;
// 	//     }
	    
// 	//     $connectstr_dbhost = preg_replace("/^.*Data Source=(.+?);.*$/", "\\1", $value);
// 	//     $connectstr_dbname = preg_replace("/^.*Database=(.+?);.*$/", "\\1", $value);
// 	//     $connectstr_dbusername = preg_replace("/^.*User Id=(.+?);.*$/", "\\1", $value);
// 	//     $connectstr_dbpassword = preg_replace("/^.*Password=(.+?)$/", "\\1", $value);
// 	// }
	
// 	// echo $connectstr_dbhost ."<br>";
// 	// echo $connectstr_dbusername."<br>";
// 	// echo $connectstr_dbpassword."<br>";
// 	// echo $connectstr_dbname;
	
// 	$link = mysqli_connect($connectstr_dbhost, $connectstr_dbusername, $connectstr_dbpassword,$connectstr_dbname);
	
// 	if (!$link)
// 	{
// 	    echo "Error: Unable to connect to MySQL." . PHP_EOL;
// 	    echo "Debugging errno: " . mysqli_connect_errno() . PHP_EOL;
// 	    echo "Debugging error: " . mysqli_connect_error() . PHP_EOL;
// 	    exit;
// 	}  
    
//     $sql = "DELETE FROM giornate";
        
//     $query = mysqli_query($link, $sql);
//     if(!$query)
//     {
//         echo "errore alla $riga riga";
//         break;
//     }

// if (($handle = fopen("kelvin.csv", "r")) !== FALSE) {
//     $riga = 1;
//     while (($data = fgetcsv($handle, 1000, ";")) !== FALSE) {
//         $num = count($data);
        
//         $row = $data;
//         $riga++;
        
//         $date_arr = explode('/', $row[0]);
//         $row[0] = $date_arr[2]. str_pad($date_arr[1], 2, '0', STR_PAD_LEFT) . str_pad($date_arr[0], 2, '0', STR_PAD_LEFT);
//         $row[1] = $row[1] ? date('H:i', strtotime(str_replace('.', ':', $row[1]))) : '';
//         $row[2] = $row[2] ?  date('H:i', strtotime(str_replace('.', ':', $row[2]))) : '';
//         $row[3] = $row[3] ?  date('H:i', strtotime(str_replace('.', ':', $row[3]))) : '';
//         $row[4] = $row[4] ?  date('H:i', strtotime(str_replace('.', ':', $row[4]))) : '';
//         $row[5] = $row[5] ?  date('H:i', strtotime(str_replace('.', ':', $row[5]))) : '';
//         $row[6] = $row[6] ?  date('H:i', strtotime(str_replace('.', ':', $row[6]))) : '';
       
        
        
//         $sql = "INSERT INTO giornate (giorno, idUtente, entrata_mattino, uscita_mattino, pausa_inizio, pausa_fine, entrata_pomeriggio, uscita_pomeriggio) 
//                 VALUES ('$row[0]', 1,'$row[1]','$row[2]','$row[3]','$row[4]','$row[5]','$row[6]')";
        
//         $query = mysqli_query($link, $sql);
//         if(!$query)
//         {
//             echo "errore alla $riga riga";
//             echo "<pre>".print_r($row, 1)."</pre>";
//             break;
//         }

//     }
//     fclose($handle);
// }
 ?>