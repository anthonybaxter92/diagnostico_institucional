/**
 * @author Antonio Baez
 * created on 30.09.2020
 */
(function () {
  'use strict';

  angular.module('DiagnosticoInstitucional.modules.administration', ['ui.select', 'ngSanitize'])
      .config(routeConfig);

  /** @ngInject */
  function routeConfig($stateProvider, $urlRouterProvider) {
    $stateProvider
        .state('administration', {
          url: '/administration',
          template : '<ui-view  autoscroll="true" autoscroll-body-top></ui-view>',
          abstract: true,
          //controller: 'AdministrationModuleCtrl',
          title: 'Administración',
          sidebarMeta: {
            icon: 'ion-navigate',
            order: 0,
          },
        })
        .state('administration.areas', {
          url: '/area',
          templateUrl: 'areas/areas',
          controller: 'CatalogModuleCtrl',
          title: 'Áreas',
          sidebarMeta: {
            order: 0,
          },
        })
        .state('administration.clasifications', {
          url: '/clasifications',
          templateUrl: 'clasification/clasifications',
          controller: 'CatalogModuleCtrl',
          title: 'Clasificaciones',
          sidebarMeta: {
            order: 1,
          },
        })
        .state('administration.documents', {
          url: '/documents',
          templateUrl: 'documents/documents',
          controller: 'CatalogModuleCtrl',
          title: 'Documentos de Institución',
          sidebarMeta: {
            order: 2,
          },
        })
        .state('administration.income_source', {
          url: '/income_source',
          templateUrl: 'income_sources/income_sources',
          controller: 'CatalogModuleCtrl',
          title: 'Fuentes de Ingreso',
          sidebarMeta: {
            order: 3,
          },
        })
        .state('administration.positions', {
          url: '/positions',
          templateUrl: 'positions/positions',
          controller: 'CatalogModuleCtrl',
          title: 'Puestos en el Consejo',
          sidebarMeta: {
            order: 4,
          },
        })
        .state('administration.property_type', {
          url: '/property_type',
          templateUrl: 'property_type/property_types',
          controller: 'CatalogModuleCtrl',
          title: 'Tipo de Propiedad',
          sidebarMeta: {
            order: 5,
          },
        })
        .state('administration.questions_and_responses', {
          url: '/questions_and_responses',
          templateUrl: 'questions_and_responses/questions_and_responses',
          controller: 'CatalogModuleCtrl',
          title: 'Preguntas y Respuestas',
          sidebarMeta: {
            order: 6,
          },
        })
        .state('administration.subarea', {
          url: '/subarea',
          templateUrl: 'subareas/subareas',
          controller: 'CatalogModuleCtrl',
          title: 'Subárea',
          sidebarMeta: {
            order: 7,
          },
        })
        .state('administration.users', {
          url: '/usuarios',
          templateUrl: 'users/users',
          controller: 'UsersModuleCtrl',
          title: 'Usuarios',
          sidebarMeta: {
            order: 10,
          },
        });
      
    $urlRouterProvider.when('/usuarios','/usuarios/usuarios');
  }

})();