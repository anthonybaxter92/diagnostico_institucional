(function() {
  'use strict';

  angular.module('DiagnosticoInstitucional.theme.components')
    .directive('baWizard', baWizard);

  /** @ngInject */
  function baWizard($rootScope) {
    return {
      restrict: 'E',
      transclude: true,
      //templateUrl: 'app/theme/components/baWizard/baWizard.html',
      templateUrl: $rootScope.theme.t_baWizard,
      controllerAs: '$baWizardController',
      controller: 'baWizardCtrl'
    }
  }
})();
