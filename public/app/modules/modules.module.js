/**
 * @author Antonio Baez
 * created on 29.09.2020
 */
(function () {
    'use strict';
  
      // Get permission allowed to user
      //alert($("#permissions").val());
      
      var permissions_string = $("#permissions").val();
      var permisos = permissions_string.split("-");
      
      //console.log(permisos);
      
      var modulos = [
          'ui.router',
          'DiagnosticoInstitucional.modules.main',
          /*'DiagnosticoInstitucional.modules.company',
          'DiagnosticoInstitucional.modules.administration',*/
          /*'DiagnosticoInstitucional.modules.profile',*/
      ];
      
      var modules = modulos.concat(permisos);
      
      /*var Modulos = [
          'ui.router',
  
        ];*/
      
    angular.module('DiagnosticoInstitucional.modules', modules)
        .config(routeConfig);
  
    /** @ngInject */
    function routeConfig($urlRouterProvider, baSidebarServiceProvider) {
      $urlRouterProvider.otherwise('/main');
      
        /*baSidebarServiceProvider.addStaticItem({
        title: 'Administración',
        icon: 'ion-gear-a',
        subMenu: [{
          title: 'Modo Administrador',
          fixedHref: 'admin.html',
          blank: true
        }]
      });*/
        
      /*baSidebarServiceProvider.addStaticItem({
        title: 'Pages',
        icon: 'ion-document',
        subMenu: [{
          title: 'Sign In',
          fixedHref: 'auth.html',
          blank: true
        }, {
          title: 'Sign Up',
          fixedHref: 'reg.html',
          blank: true
        }, {
          title: 'User Profile',
          stateRef: 'profile'
        }, {
          title: '404 Page',
          fixedHref: '404.html',
          blank: true
        }]
      });
      baSidebarServiceProvider.addStaticItem({
        title: 'Menu Level 1',
        icon: 'ion-ios-more',
        subMenu: [{
          title: 'Menu Level 1.1',
          disabled: true
        }, {
          title: 'Menu Level 1.2',
          subMenu: [{
            title: 'Menu Level 1.2.1',
            disabled: true
          }]
        }]
      });*/
      /*baSidebarServiceProvider.addStaticItem({
        title: 'Servicios',
        icon: 'ion-person',
        subMenu: [{
          title: 'Menu Level 1.1',
          disabled: true
        }, {
          title: 'Menu Level 1.2',
          subMenu: [{
            title: 'Menu Level 1.2.1',
            disabled: true
          }]
        }]
      });*/
    }
  
  })();