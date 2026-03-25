/**
 * @author Antonio Baez
 * created on 30.09.2020
 */
(function () {
  'use strict';

  angular.module('DiagnosticoInstitucional.modules.administration')
      .controller('UsersModuleCtrl', UsersModuleCtrl);

  /** @ngInject */
  function UsersModuleCtrl($scope, $http, $filter, fileReader, $window, $location, $state, $uibModal, $timeout, editableOptions, editableThemes) {
     
    var vm = this;
      
    /* tabla usuarios ----------------------------------------------------------------------------------*/

    $scope.usuarios_table = {};
    $scope.usuarios_table.tamanioTablaListaUsuarios = 10;
    $scope.listaUsuarios_loaded = false;

    $scope.refreshTables = function(){
        $scope.getListaUsuarios().then(function(data) {
          $scope.usuarios_table.listaUsuarios = data;
          $scope.usuarios_table.listaU = data;
          $scope.listaUsuarios_loaded = true;
        });
    }

    $scope.getListaUsuarios = function(){
      return $http.get('users/list_table_users').then(function (response) {
          return response.data;
      });
    }
    
    $scope.refreshTables();
      
  }

})();
  