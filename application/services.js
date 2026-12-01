diarioApp.factory('wsService', wsService);
function wsService($q, $http, $httpParamSerializerJQLike, $location, $rootScope, baseUrl)
{
	var service = {};
	
	service.get = function(url, data, callback, error)
	{
		return $http.get(baseUrl+url, {params: data}).then(
			function(response)
			{
				if(response.data.success)
				{
					callback(response.data);
				}
				else
				{
					if(error !== undefined)
					{
						error(response.data);
					}	
				}
			}, 
			function(response)
			{
				return $q.reject(response.status + " " + (response.data != undefined ? response.data.error : ""));
			}
		);
	};
	
	service.post = function(url, data, callback, error)
	{
		$http.defaults.headers.post['Content-Type'] = 'application/x-www-form-urlencoded;charset=utf-8';
		return $http.post(baseUrl+url, $httpParamSerializerJQLike(data)).then(
			function(response)
			{
				if(response.data.success)
				{
					callback(response.data);
				}
				else
				{
					if(error !== undefined)
					{
						error(response.data);
					}
				}
			},
			function(response)
			{
				return $q.reject(response.status + " " + (response.data != undefined ? response.data.error : ""));
			}
		);	
	};
	return service;
}


diarioApp.factory('AuthService', AuthService);

function AuthService($http, $cookies, $rootScope, $location, wsService, baseUrl)
{
	var service = {};
	
	service.Login = function(username, password, callback, errorCallback)
	{
		wsService.post('login.php',
		{
			action: 'login',
			username: username,
			password: password,
		},
		function(response)
		{
			callback(response);
		},
		function(response)
		{
			errorCallback(response);
		});
	}
	
	service.SetCredentials = function(user)
	{
		$rootScope.globals.currentUser = {};
		$rootScope.globals.currentUser.id = user.id;
		$rootScope.globals.currentUser.nome = user.nome;
		$rootScope.globals.currentUser.cognome = user.cognome;
		$rootScope.globals.currentUser.utente = user.utente;
		$rootScope.globals.currentUser.token = user.tk;
		
		$http.defaults.headers.common['Authorization'] = 'Aidiro ' +  user.tk;
		$cookies.putObject('currentUser', $rootScope.globals.currentUser);
	}
	
	service.ClearCredentials = function()
	{
		$rootScope.globals = {};
		$cookies.remove('currentUser');
	}
	
	return service;
}