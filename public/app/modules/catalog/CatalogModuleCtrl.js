/**
 * @author Antonio Baez
 * created on 24.10.2020
 */
(function () {
  'use strict';

  angular.module('DiagnosticoInstitucional.modules.administration')
      .controller('CatalogModuleCtrl', CatalogModuleCtrl);

  /** @ngInject */
  function CatalogModuleCtrl($scope, $http, $filter, fileReader, $window, $location, $state, $uibModal, $timeout, editableOptions, editableThemes) {
     
    var vm = this;
      
    /* tablas ----------------------------------------------------------------------------------*/

    $scope.areas_table = {};
    $scope.areas_table.tamanioTablaListaAreas = 10;
    $scope.listaAreas_loaded = false;
      
    $scope.clasificaciones_table = {};
    $scope.clasificaciones_table.tamanioTablaListaClasificaciones = 10;
    $scope.listaClasificaciones_loaded = false;
      
    $scope.documentos_table = {};
    $scope.documentos_table.tamanioTablaListaDocumentos = 10;
    $scope.listaDocumentos_loaded = false;
      
    $scope.income_sources_table = {};
    $scope.income_sources_table.tamanioTablaListaFuentesIngreso = 10;
    $scope.listaFuentesIngreso_loaded = false;
      
    $scope.positions_table = {};
    $scope.positions_table.tamanioTablaListaPosiciones = 10;
    $scope.listaPosiciones_loaded = false;
      
    $scope.property_types_table = {};
    $scope.property_types_table.tamanioTablaTiposPropiedad = 10;
    $scope.listaTiposPropiedad_loaded = false;
      
    $scope.subareas_table = {};
    $scope.subareas_table.tamanioTablaSubarea = 10;
    $scope.listaSubarea_loaded = false;
      
    $scope.questions_and_responses_table = {};
    $scope.questions_and_responses_table.tamanioTablaQuestionsAndResponses = 10;
    $scope.listaQuestionsAndResponses_loaded = false;
      
    $scope.selectedArea = {};
    $scope.standardArea = {};
    $scope.standardSelectArea = [
        {id:0, name:"Cargado Datos ..."}
    ];
      
    $scope.selectedSubarea = {};
    $scope.standardSubarea = {};
    $scope.standardSelectSubarea = [
        {id:0, name:"Cargado Datos ..."}
    ];

    $scope.refreshTables = function(){
        
        $scope.getListaAreas().then(function(data) {
          $scope.areas_table.listaAreas = data;
          $scope.areas_table.listaA = data;
          $scope.listaAreas_loaded = true;
        });
        
        $scope.getListaClasificaciones().then(function(data) {
          $scope.clasificaciones_table.listaClasificaciones = data;
          $scope.clasificaciones_table.listaC = data;
          $scope.listaClasificaciones_loaded = true;
        });
        
        $scope.getListaDocumentos().then(function(data) {
          $scope.documentos_table.listaDocumentos = data;
          $scope.documentos_table.listaD = data;
          $scope.listaDocumentos_loaded = true;
        });
        
        $scope.getListaFuentesIngreso().then(function(data) {
          $scope.income_sources_table.listaFuentesIngreso = data;
          $scope.income_sources_table.listaFI = data;
          $scope.listaFuentesIngreso_loaded = true;
        });
        
        $scope.getListaFuentesIngreso().then(function(data) {
          $scope.positions_table.listaPuestosConsejo = data;
          $scope.positions_table.listaPC = data;
          $scope.listaPuestos_loaded = true;
        });
        
        $scope.getListaTiposPropiedad().then(function(data) {
          $scope.property_types_table.listaTiposPropiedad = data;
          $scope.property_types_table.listaTP = data;
          $scope.listaTiposPropiedad_loaded = true;
        });
        
        $scope.getListaSubareas().then(function(data) {
          $scope.subareas_table.listaSubareas = data;
          $scope.subareas_table.listaSA = data;
          $scope.listaSubarea_loaded = true;
        });
        
        $scope.getListaQuestionsAndResponses_table().then(function(data) {
          $scope.questions_and_responses_table.listaQuestionsAndResponses = data;
          $scope.questions_and_responses_table.listaQR = data;
          $scope.listaQuestionsAndResponses_loaded = true;
        });
        
    }

    $scope.getListaAreas = function(){
      return $http.get('areas/list_table_areas').then(function (response) {
          return response.data;
      });
    }
    
    $scope.getListaClasificaciones = function(){
      return $http.get('clasification/get_clasifications_list').then(function (response) {
          return response.data;
      });
    }
    
    $scope.getListaDocumentos = function(){
      return $http.get('documents/list_table_documents').then(function (response) {
          return response.data;
      });
    }
    
    $scope.getListaFuentesIngreso = function(){
      return $http.get('income_sources/list_table_income_sources').then(function (response) {
          return response.data;
      });
    }
    
    $scope.getListaPuestos = function(){
      return $http.get('positions/list_table_positions').then(function (response) {
          return response.data;
      });
    }
    
    $scope.getListaTiposPropiedad = function(){
      return $http.get('property_type/get_property_type_list').then(function (response) {
          return response.data;
      });
    }
    
    $scope.getListaSubareas = function(){
      return $http.get('subareas/list_table_subareas').then(function (response) {
          return response.data;
      });
    }
    
    $scope.getListaQuestionsAndResponses_table = function(){
      return $http.get('questions_and_responses/get_questions_and_responses').then(function (response) {
          return response.data;
      });
    }
    
    $http.get("areas/list_table_areas").then(function (response) {
      $scope.standardSelectArea = response.data;
    });
      
    $scope.getSubareas = function (item, model){
        
        $http.get("subareas/get_subareas/"+model.id).then(function (response) {
            $scope.standardSelectSubarea = response.data;
        });
    }
    
    $scope.refreshTables();
      
  }

})();
  