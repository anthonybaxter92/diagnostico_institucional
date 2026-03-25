'use strict';

var app = angular.module('DiagnosticoInstitucional', [
  'ngAnimate',
  'ngSanitize',
  'ui.bootstrap',
  'ui.sortable',
  'ui.router',
  'ui.select',
  'ngTouch',
  'toastr',
  'smart-table',
  "xeditable",
  'ui.slimscroll',
  'ngJsTree',
  'angular-progress-button-styles',

  'DiagnosticoInstitucional.theme',
  //'DiagnosticoInstitucional.pages',
  'DiagnosticoInstitucional.modules'
]);

app.run(function($rootScope) {
   
  $rootScope.theme = {};
  $rootScope.modules = {};
  
});