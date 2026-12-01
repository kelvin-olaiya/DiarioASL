angular.module('presenze', []).controller('PresenzeController', presenzeController);

function presenzeController($scope, $rootScope, wsService)
{
	$scope.giornate = [];
	
	$scope.getGiornate = function()
	{
		wsService.get('registro.php',
		{
			action: 'getGiornate'
		},
		function(response){
			$scope.giornate = angular.copy(response.dati);
		});
	};
	
	$scope.getGiornate();
	
	$scope.giornata = {};
	$scope.getGiornata = function(id)
	{
		wsService.get('registro.php',
		{
			action: 'getGById',
			id: id
		},
		function(response){
			$scope.giornata = angular.copy(response.dati[0]);
			$scope.giornata.data = $scope.giornata.giorno.split('-').reverse().join('/');
		})
	}
	
	$scope.editGiornata = function(id)
	{
		$scope.giornata = {};
		$scope.getGiornata(id);
	}
	
	$scope.newGiornata = function()
	{
		$scope.giornata = {};
	}
	
	$scope.registraGiornata = function()
	{
		$scope.giornata.giorno = typeof $scope.giornata.data != 'undefined' && $scope.giornata.data > '' ? $scope.giornata.data.split('/').reverse().join('-') : '';
		if($scope.giornata.giorno == '')
		{
			swal('', 'devi specificare un giorno', 'error');
			return;
		}
		wsService.post('registro.php',
		{
			action: 'registraGiornata',
			giornata: $scope.giornata
		}, 
		function(response) {
			swal('',response.messaggio,'success');
			$scope.getGiornate();
			$('#orariModal').modal('hide');		
		});
	}
	
	$scope.eliminaGiornata = function(id)
	{
		wsService.post('registro.php',
		{
			action: 'eliminaGiornata',
			id: id
		}, 
		function(response) {
			//swal('',response.messaggio,'success');
			$scope.getGiornate();	
		});
	}
	
}