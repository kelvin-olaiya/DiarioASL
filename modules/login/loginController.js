angular.module('login', []).controller('LoginController', loginController);
	
function loginController($scope, $rootScope, $location, $route, wsService, $cookies, AuthService)
{
	$scope.user = {};
	
	$scope.login = function()
	{
		AuthService.Login($scope.user.username, $scope.user.password, 
			function(response)
			{
				AuthService.SetCredentials(response.dati);
				$location.path('/dashboard');
				$rootScope.globals.authenticated = true;
			},
			function(response)
			{
				AuthService.ClearCredentials();
				console.log("CiccioCICI");
			}
		);
	};
	
	
	console.log($cookies);
}