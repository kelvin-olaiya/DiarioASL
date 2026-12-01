angular.module('home', []).controller('DashboardController', dashboardController);
	
function dashboardController($scope, $rootScope, $location, $route, wsService, $cookies)
{
	$scope.activities = [
		{
			icon: 'far fa-clock',
			title: 'Orari',
			description: "Firma gli orari della giornata odierna",
			target: 'orariModal'
		},
		{
			icon: 'fas fa-tasks',
			title: 'Attività',
			description: 'Registra le attività della giornata',
			target: ''
		},
		{
			icon: 'fas fa-pencil-alt',
			title: 'Diario',
			description: 'Scrivi il diario di oggi',
			target: ''
		}
	];
	
	$scope.controls = {};
	$scope.controls.inserimentoManuale = false;
	
	$scope.riepilogoGiornata = {};
	$scope.giornata = {};
	
	$scope.getRiepilogoGiornata = function()
	{
		wsService.get('giornata.php',
		{
			action: 'getGiornata'
		},
		function(response) {
			$scope.riepilogoGiornata = angular.copy(response.dati[0]);
			$scope.giornata = angular.copy(response.dati[0]);	
		});
	};
	
	$scope.preparaModal = function()
	{
		$scope.getRiepilogoGiornata();
	}
	
	$scope.toggleInserimentoManuale = function()
	{
		if($scope.controls.inserimentoManuale)
		{
			$scope.controls.inserimentoManuale = false;
			return;
		}
		
		$scope.controls.inserimentoManuale = true;	
	}
	
	$scope.registra = function(turno)
	{
		wsService.post('giornata.php',
		{
			action: 'registra',
			turno: turno
		}, 
		function(response) {
			swal('',response.messaggio,'success');
			$scope.getRiepilogoGiornata();				
		});
	};
	
	$scope.registraGiornata = function()
	{
		wsService.post('giornata.php',
		{
			action: 'registraGiornata',
			giornata: $scope.giornata
		}, 
		function(response) {
			swal('',response.messaggio,'success');
			$scope.getRiepilogoGiornata();
			$scope.controls.inserimentoManuale = false;				
		});
	}
	
	$scope.info = {};
	
	$scope.getTotalHours = function()
	{
		wsService.get('registro.php',
		{
			action: 'gth'
		},
		function(response) {
			$scope.info.hours = response.dati;
		});
	};
	
	$scope.viewInfo = function()
	{
		$scope.getTotalHours();
		$('#infoModal').modal('show');
	}
	
	$scope.cambiaVista = function(vista)
	{
		$location.path(vista);
	}
	
	function weekDay(dataInDb)
	{
		// la data deve essere in formato DB
		var giorni = ['DOM', 'LUN', 'MAR', 'MER', 'GIO', 'VEN', 'SAB'];
		var parts = dataInDb.split('-');
		
		var giorno = new Date(parts[0], parts[1]-1, parts[2]);
		var indice = giorno.getDay();
		
		return giorni[indice];
	}
	
	function dateForClient(dataInDb)
	{
		return dataInDb.split('-').reverse().join('/');
	}
	
	function dateForPDF(dataInDb)
	{
		var parts = dataInDb.split('-');
		var str = ""+parts[2]+"/"+parts[1];
		return str;
	}
	
	
	$scope.stampaModello7 = function()
	{
		wsService.get('giornata.php',
			{
				action: 'getGiornate'
			},
			function(response)
			{
				var dati = response.dati;
				
				var tableBody = [
						[{text: 'Giorno', rowSpan: 2, fontSize: 10, bold: true, margin:[2,30, 2,0]}, 
							{text: 'DATA', rowSpan: 2, fontSize: 10, bold: true, margin:[2,30, 2,0]}, 
							{text: 'Mattino', colSpan: 4, fontSize: 10, alignment: 'center', margin: [0,0,0,15]},
							{},{},{}, {text: 'Pomeriggio', colSpan: 2, fontSize: 10, margin: [0,0,0,15]},{},
							{text:'Motivazione\neventuale\nassenza', rowSpan: 2, fontSize: 8, alignment: 'center', margin: [0,0, 0,0]},
							{text:'FIRMA\nVISITA\nTUTOR\nSCOLASTICO', rowSpan: 2, fontSize: 10, bold: true, alignment: 'center', margin: [0,0, 0,0]},
							{text: 'FIRMA\nPRESENZA\nSTUDENTE', rowSpan: 2, fontSize: 10, bold: true, alignment: 'center', margin:[0,0, 0,0]}
						],
						[{},{},{text: 'Ora\nentrata', fontSize: 10, bold: true, alignment: 'center'},
							{text: 'Ora\nuscita', fontSize: 10,bold:true, alignment: 'center'},
							{text: 'Ora\ninizio\npausa', fontSize: 10,bold: true, alignment: 'center'},
							{text:'Ora\nfine\npausa', fontSize: 10,bold:true, alignment: 'center'},
							{text: 'Ora\nentrata', fontSize: 10,bold:true, alignment: 'center'}, 
							{text: 'Ora\nuscita', fontSize: 10,bold: true, alignment: 'center'},{},{},{}]
					];
					// var giornate = [
					// 		[{text:'LUN', margin:[0, 12], alignment: 'center'}, 
					// 			{text:'28/05', fontSize:10, margin:[0, 12], alignment: 'center'},
					// 			{text:'08:30', fontSize:10, margin:[0, 12], alignment: 'center'},
					// 			{text:'13:00', fontSize:10, margin:[0, 12], alignment: 'center'},
					// 			{text:'11:00', fontSize:10, margin:[0, 12], alignment: 'center'},
					// 			{text:'11:15', fontSize:10, margin:[0, 12], alignment: 'center'},
					// 			{text:'14:30', fontSize:10, margin:[0, 12], alignment: 'center'},
					// 			{text:'18:00', fontSize:10, margin:[0, 12], alignment: 'center'},'','',''],
					// 	];
						
					var giornate = [];
						
					function tableCell(testo, first)
					{
						if(first)
						{
							return {text: testo, margin: [0,12], alignment: 'center'};
						}
						else{
							return {text: testo, margin: [0,12], fontSize: 10, alignment: 'center'};
						}
					}
					
					if(dati.length == 0)
					{
						var riga = [
							{text: "NESSUNA PRESENZA REGISTRATA", margin: [0,12], fontSize: 15, bold: true, alignment: 'center', colSpan: 11}
						];
						
						giornate.push(riga);
					}
					
					for(var i = 0; i < dati.length; i++)
					{
						var riga = [
							tableCell(weekDay(dati[i].giorno), true),
							tableCell(dateForPDF(dati[i].giorno), false),
							tableCell(dati[i].entrata_mattino, false),
							tableCell(dati[i].uscita_mattino, false),
							tableCell(dati[i].pausa_inizio, false),
							tableCell(dati[i].pausa_fine, false),
							tableCell(dati[i].entrata_pomeriggio, false),
							tableCell(dati[i].uscita_pomeriggio, false),
							'','',''
						];
						giornate.push(riga);
					}
						
					for(var i = 0; i < giornate.length; i++)
					{
						tableBody.push(giornate[i]);
					}
					
					
					var dd = {
						content: [
									{
										table: {
											widths: ['*','*','*'],
											body:[
													[
														{text:['Liceo Scientifico Statale',
														 '\nLeonardo Da Vinci',
														 '\nLiceo scientifico con opzione',
														 '\nScienze applicate - Indirizzo',
														 '\nSportivo - Liceo Linguistico',
														 '\nhttp://www.liceodavincijesi.gov.it'], rowSpan: 2, alignment: 'center', margin: 9, fontSize: 9, bold: true},
														 
														  {text:['ALTERNANZA',
														   '\nSCUOLA-LAVORO'], rowSpan: 2, alignment: 'center', margin: 10, bold: true, fontSize: 14},
														   
														  {text: 'Mod. 7', alignment: 'right', margin: 10},
													],
													[{},{},{text: 'a.s 2017/2018', alignment: 'center', margin: 20}],
													[{text:'FOGLIO PRESENZE', colSpan: 3, alignment: 'center', bold: true}]
											]
										},
										margin: [0,0,0,40],
									},
									{
										table: {
											widths: ['*','*'],
											body: [
												[{text:'STUDENTE: Kelvin Olaiya\n\nClasse: 4BS\n\nCorso: Scienze Applicate', fontSize: 9},{text:'AZIENDA/ENTE: Kite Labs S.r.l\n\nIndirizzo: Via Pasquinelli 2/A, Jesi AN\n\nTutor az.le: Matteo Casci', fontSize: 9}]
											]
											
										},
										margin: [7,0,7,10]
									},
									{
										table: {
											widths:['8.15%','7.60%','8.15%','7.07%','7.07%','7.07%','8.15%','7.07%','11.41%','15.22%','13.04%'],
											body: tableBody,
											dontBreakRows: true
										},
										defaultStyle: {
											fontSize: 10
										},
										margin: [0,0,0,40]
									},
									{
										text: 'Data ..............................                 FIRMA TUTOR AZIENDALE ..........................................',
										margin: [15,0]
									}
								]
					};
					
					pdfMake.createPdf(dd).download('Olaiya_mod7.pdf');
					
	            });	
			
	}
}