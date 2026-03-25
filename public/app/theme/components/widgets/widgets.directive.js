/**
 * @author v.lugovksy
 * created on 16.12.2015
 */
(function () {
  'use strict';

  angular.module('DiagnosticoInstitucional.theme.components')
      .directive('widgets', widgets);

  /** @ngInject */
  function widgets($rootScope) {
    return {
      restrict: 'EA',
      scope: {
        ngModel: '='
      },
      //templateUrl: 'app/theme/components/widgets/widgets.html',
      templateUrl: $rootScope.theme.t_widgets,
      replace: true
    };
  }

})();