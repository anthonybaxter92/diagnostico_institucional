/**
 * @author v.lugovsky
 * created on 10.12.2016
 */
(function () {
  'use strict';

  angular.module('DiagnosticoInstitucional.theme.inputs')
      .directive('baSwitcher', baSwitcher);

  /** @ngInject */
  function baSwitcher($rootScope) {
    return {
      //templateUrl: 'app/theme/inputs/baSwitcher/baSwitcher.html',
      templateUrl: $rootScope.theme.t_baSwitcher,
      scope: {
        switcherStyle: '@',
        switcherValue: '='
      }
    };
  }

})();
