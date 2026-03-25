/**
 * @author Antonio Baez
 * created on 29.09.2020
 */
(function () {
    'use strict';
  
    angular.module('DiagnosticoInstitucional.modules.main', [])
        .config(routeConfig);
  
    /** @ngInject */
    function routeConfig($stateProvider) {
      $stateProvider
          .state('main', {
            url: '/main',
            templateUrl: 'main/wellcome',
            title: 'Principal',
            sidebarMeta: {
              icon: 'ion-android-home',
              order: 0,
            },
          });
    }
  
  })();
  