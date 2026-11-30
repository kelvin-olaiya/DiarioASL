/*
	Dovro gestire tutta la questione Angular
*/

var diarioApp = angular.module('DiarioDiBordo', 
  [
    'ngRoute',
    'login',
    'ngCookies',
    'home',
    'NavBar',
    'presenze'
  ]);
  
diarioApp.config(function($routeProvider, $locationProvider)
{
  $locationProvider.hashPrefix('');
  
  $routeProvider
  .when('/',
  {
    templateUrl: 'modules/login/views/login.html',
    controller: 'LoginController'
  })
  .when('/dashboard',
  {
    templateUrl: 'modules/dashboard/views/dashboard.html',
    controller: 'DashboardController'
  })
  .when('/presenze',
  {
    templateUrl: 'modules/presenze/views/riepilogo.html',
    controller: 'PresenzeController'
  })
  .otherwise({redirectTo: '/'});
});


diarioApp.run(function($rootScope, wsService)
{
	$rootScope.globals = {};
  $rootScope.globals.authentiucated = false;
	$rootScope.globals.currentUser = {};
  
  $rootScope.$on('$routeChangeStart', function($event, next, current)
  {
    wsService.get('login.php', {});
    console.log('cacca');
    // ... you could trigger something here ...
 });
});

diarioApp.value('baseUrl', config.baseUrl);


// adesso provo a lavorare con FireBase


/*firebase.auth().signInWithEmailAndPassword(email, password).catch(function (error) {
  // Handle Errors here.
  var errorCode = error.code;
  var errorMessage = error.message;
  // ...
  
  console.log(errorCode);
  console.log(errorMessage);
});*/

