/**
 * @author Antonio Baez
 * created on 30.09.2020
 */
(function () {
  'use strict';

  angular.module('DiagnosticoInstitucional.modules.company', ['ui.select', 'ngSanitize'])
      .config(routeConfig);

  /** @ngInject */
  function routeConfig($stateProvider, $urlRouterProvider) {
    $stateProvider
        .state('company', {
          url: '/company',
          template : '<ui-view  autoscroll="true" autoscroll-body-top></ui-view>',
          abstract: true,
          controller: 'CompanyModuleCtrl',
          controllerAs: 'vm',
          title: 'Institución',
          sidebarMeta: {
            icon: 'ion-briefcase',
            order: 100,
          },
        })
        .state('company.information', {
          url: '/information',
          templateUrl: 'company/information',
          title: 'Empezar',
          sidebarMeta: {
            order: 0,
          },
        })
        .state('company.start_process', {
          url: '/start_process',
          templateUrl: 'company/start_process',
          title: 'Captura de datos corporativos'
        });
      
    //$urlRouterProvider.when('/company','/company/information');
  }
})();