/**
 * @author Antonio Baez
 * created on 17.10.2020
 */
(function () {
  'use strict';

  angular.module('DiagnosticoInstitucional.modules.diagnosis')
      .controller('DiagnosisModuleCtrl', DiagnosisModuleCtrl);

  /** @ngInject */
  function DiagnosisModuleCtrl($scope, $http, $filter, fileReader, $window, $location, $state, $uibModal, $timeout, editableOptions, editableThemes) {
     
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
      return $http.get('quiz/list_table_quiz_users').then(function (response) {
          return response.data;
      });
    }
    
    $scope.refreshTables();
      
    $scope.quizResults = {}
    $scope.resultsEvaluation = {}

    $scope.showQuiz = function (id){
        
        $http.get("quiz/get_result_evaluation/"+id).then(function (response) {
         
            //console.log(response.data);
            
            $scope.quizResults.nombre = response.data.nombre;
            $scope.quizResults.razon_social = response.data.razon_social;
            $scope.quizResults.rfc = response.data.rfc;
            $scope.quizResults.clasificacion = response.data.clasificacion;
            $scope.quizResults.fecha_constitucion = response.data.fecha_constitucion;
            $scope.quizResults.inicio_operacion = response.data.inicio_operacion;
            $scope.quizResults.comentarios = response.data.comentarios;
            $scope.quizResults.calle = response.data.calle;
            $scope.quizResults.numero = response.data.numero;
            $scope.quizResults.colonia = response.data.colonia;
            $scope.quizResults.ciudad = response.data.ciudad;
            $scope.quizResults.estado = response.data.estado;
            $scope.quizResults.colonia = response.data.colonia;
            $scope.quizResults.codigo_postal = response.data.codigo_postal;
            $scope.quizResults.telefono_oficina = response.data.telefono_oficina;
            $scope.quizResults.sitio_web = response.data.sitio_web;
            $scope.quizResults.correo_electronico = response.data.correo_electronico;
            $scope.quizResults.nombre_contacto = response.data.nombre_contacto;
            $scope.quizResults.telefono_contacto = response.data.telefono_contacto;
            $scope.quizResults.email_contacto = response.data.email_contacto;
            
            $scope.quizResults.mision = response.data.mision;
            $scope.quizResults.vision = response.data.vision;
            $scope.quizResults.valores = response.data.valores;
            $scope.quizResults.breve_historia = response.data.breve_historia;
            $scope.quizResults.premios = response.data.premios;
            
            $scope.refreshTables();
            
            $scope.showResultQuiz(id);

            resetForm('diagnosis.get_quiz_details');
            
        });
        
    }
    
    $scope.promedioFinal = 0;
    $scope.sumaResultados = 0;
    $scope.cantResultados = 0;
    
    $scope.showResultQuiz = function (id){
        
        $http.get("quiz/get_result_quiz/"+id).then(function (response) {
            $scope.resultsEvaluation = response.data;
            
            $scope.resultsEvaluation.forEach(promedio);
              $scope.promedioFinal = (parseFloat($scope.sumaResultados) / parseFloat($scope.cantResultados)).toFixed(2);
        });
    };
      
    function promedio(promedio){
          $scope.cantResultados++;
          $scope.sumaResultados += parseFloat(promedio.promedio_area);
      }
                                                         
 /*--------------------------------------------------------------------------------------------------*/
    
    function resetForm(stateName) {
        if ($state.is(stateName)) {
            $state.reload();
        } else {
            $state.go(stateName);
        }
    }
      
    function getAlert(page, size){
        $uibModal.open({
            animation: true,
            templateUrl: page,
            size: size,
            resolve: {
              /*items: function () {
                return $scope.items;
              }*/
            }
        });
    }
      
    $scope.progressFunction = function() {
        return $timeout(function() {}, 3000);
    };
      
/*--------------------------------------------------------------------------------------------------*/
  }

})();