angular.module('NavBar', []).controller('NavBarController', navBarController);

function navBarController($scope, $rootScope)
{
	$scope.$watch(function() {return $rootScope.globals.authenticated}, function(newValue, oldValue){
		$scope.authenticated = newValue;
		console.log(newValue);
		console.log(oldValue);	
	});
	$(document).on('click', '.menu-icon',function (){
		$('nav ul').toggleClass('showing');
	});
	
	$(window).on('scroll', function() {
		if($(window).scrollTop())
		{
			$('nav').addClass('black');
		}
		else
		{
			$('nav').removeClass('black');
		}
	})
}