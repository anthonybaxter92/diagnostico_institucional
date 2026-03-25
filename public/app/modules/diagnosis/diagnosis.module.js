/**
 * @author Antonio Baez
 * created on 15.10.2020
 */
(function () {
  'use strict';

  angular.module('DiagnosticoInstitucional.modules.diagnosis', ['ui.select', 'ngSanitize'])
      .config(routeConfig);

  /** @ngInject */
  function routeConfig($stateProvider, $urlRouterProvider) {
    $stateProvider
        .state('diagnosis', {
          url: '/diagnostico',
          template : '<ui-view  autoscroll="true" autoscroll-body-top></ui-view>',
          abstract: true,
          controller: 'DiagnosisModuleCtrl',
          title: 'Diagnóstico',
          sidebarMeta: {
            icon: 'ion-grid',
            order: 0,
          },
        })
        .state('diagnosis.users', {
          url: '/encuestas',
          templateUrl: 'quiz/quiz_users',
          title: 'Encuestas Realizadas',
          sidebarMeta: {
            order: 1,
          },
        })
        .state('diagnosis.get_quiz_details', {
          url: '/detalle_encuesta',
          templateUrl: 'quiz/quiz',
          title: 'Detalles de la Encuesta', 
        });
      
    //$urlRouterProvider.when('/diagnostico');
  }

})();