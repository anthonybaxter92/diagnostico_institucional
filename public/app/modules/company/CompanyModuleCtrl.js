/**
 * @author Antonio Baez
 * created on 30.08.2020
 */
(function () {
  'use strict';

  angular.module('DiagnosticoInstitucional.modules.company')
      .controller('CompanyModuleCtrl', CompanyModuleCtrl);

  /** @ngInject */
  function CompanyModuleCtrl($rootScope, $scope, $http, $filter, $window, $location, $state, $uibModal, $timeout, editableOptions, editableThemes) {
        
      var vm = this;
      
      var timelineBlocks = $('.cd-timeline-block'),
        offset = 0.8;

    //hide timeline blocks which are outside the viewport
    hideBlocks(timelineBlocks, offset);

    //on scolling, show/animate timeline blocks when enter the viewport
    $(window).on('scroll', function () {
      if (!window.requestAnimationFrame) {
        setTimeout(function () {
          showBlocks(timelineBlocks, offset);
        }, 100);
      } else {
        window.requestAnimationFrame(function () {
          showBlocks(timelineBlocks, offset);
        });
      }
    });

    function hideBlocks(blocks, offset) {
      blocks.each(function () {
        ( $(this).offset().top > $(window).scrollTop() + $(window).height() * offset ) && $(this).find('.cd-timeline-img, .cd-timeline-content').addClass('is-hidden');
      });
    }

    function showBlocks(blocks, offset) {
      blocks.each(function () {
        ( $(this).offset().top <= $(window).scrollTop() + $(window).height() * offset && $(this).find('.cd-timeline-img').hasClass('is-hidden') ) && $(this).find('.cd-timeline-img, .cd-timeline-content').removeClass('is-hidden').addClass('bounce-in');
      });
    }
      
/*--------------------------------------------------------------------------------------------------*/
    
    $scope.showResult = 0;
      
    $scope.promedioFinal = 0;
    $scope.sumaResultados = 0;
    $scope.cantResultados = 0;
      
      $scope.showResultsQuiz = function() {
          $scope.showResult = 1;
          
          $http.get("quiz/get_result_quiz/"+$rootScope.user.id).then(function (response) {
            $scope.resultsEvaluation = response.data;
              $scope.resultsEvaluation.forEach(promedio);
              $scope.promedioFinal = (parseFloat($scope.sumaResultados) / parseFloat($scope.cantResultados)).toFixed(2);
              
              
          });
      };
      
      function promedio(promedio){
          $scope.cantResultados++;
          $scope.sumaResultados += parseFloat(promedio.promedio_area);
      }
      
    vm.generalInfo = {};
    vm.aboutUs = {};
    vm.evaluation = {};
      
    //vm.personalInfo = {};
    //vm.productInfo = {};
    //vm.shipment = {};

    /*vm.arePersonalInfoPasswordsEqual = function () {
      return vm.personalInfo.confirmPassword && vm.personalInfo.password == vm.personalInfo.confirmPassword;
    };*/
      
    
    $scope.dt1 = new Date();
    $scope.dt2 = new Date();
      
    $scope.open1 = open1;
    $scope.open2 = open2;
    $scope.opened1 = false;
    $scope.formats = ['dd-MMMM-yyyy', 'yyyy/MM/dd', 'dd.MM.yyyy', 'yyyy-MM-dd', 'shortDate'];
    $scope.format = $scope.formats[3];
    $scope.options = {
        dateDisabled: disabled,
        showWeeks: false
    };
    
    function open1() {
        $scope.opened1 = true;
    }
      
    function open2() {
        $scope.opened2 = true;
    }
    
    function disabled(data) {
        var date = data.date,
        mode = data.mode;
        return mode === 'day' && (date.getDay() === 0 || date.getDay() === 6);
    }
      
    $scope.selectedClasificacion = {};
    $scope.standardClasificacion = {};
    $scope.standardSelectClasificacion = [
        {id:0, name:"Cargado Datos ..."}
    ];
    
    $scope.selectedPropertyType = {};
    $scope.standardPropertyType = {};
    $scope.standardSelectPropertyType = [
        {id:0, name:"Cargado Datos ..."}
    ];
      
    $scope.selectedCity = {};
    $scope.standardCity = {};
    $scope.standardSelectCity = [
        {id:0, name:"Cargado Datos ..."}
    ];
      
    $http.get("clasification/get_clasifications_list").then(function (response) {
      $scope.standardSelectClasificacion = response.data;
      $scope.selectedClasificacion.selected = response.data[0];
    });
      
    $http.get("property_type/get_property_type_list").then(function (response) {
      $scope.standardSelectPropertyType = response.data;
      $scope.selectedPropertyType.selected = response.data[0];
    });
      
    $http.get("city/get_cities_list").then(function (response) {
      $scope.standardSelectCity = response.data;
      $scope.selectedCity.selected = response.data[0];
    });
    
    $scope.quiz = {};
      
    $http.get("quiz/get_quiz").then(function (response) {
      $scope.quiz = response.data;
    });
    
    $scope.preguntas = {};
    $scope.respuestas = {};
    $scope.no_aplica = {};
    
    $scope.sending = false;
      
     $scope.validated = 1; 

     $scope.totalPreguntas = 0;

     $scope.activateValidations = 0;

    $scope.nextQuestion = function (id){

        if($scope.validated && vm.evaluation.$submitted){
            var id_count = id;
            
            while(id_count < $scope.totalPreguntas){
                //if(((($scope.preguntas[id_count+1] == undefined) || ($scope.respuestas[id_count+1] === null)) || (document.getElementById("question"+(id_count+1)).value == 0) && ($scope.no_aplica[id_count+1] == "")) && (document.getElementById("questionSection"+(id_count+1)) != null)){
                if((($scope.preguntas[id_count+1] == undefined) || ($scope.respuestas[id_count+1] === null)) && (document.getElementById("questionSection"+(id_count+1)) != null)){
                    //if(document.getElementById("questionSection"+(id+1)) != null){
                        var elmnt = document.getElementById("questionSection"+(id-1));
                        //var elmnt = document.getElementById("questionSection"+(id+1));
                        elmnt.scrollIntoView();
                    //}
                    break;
                }
                id_count++;
            }
            //console.log(Object.keys($scope.preguntas).length);
            //console.log($scope.preguntas[1]);
        }
    }  

      $scope.validateForm = function() {
        //console.log(vm.evaluation.$submitted);
        //console.log(document.querySelector(".has_erro_qq"));
        //console.log("valores: "+($scope.validated && vm.evaluation.$submitted));
        if($scope.validated && vm.evaluation.$submitted){
            //console.log($scope.validated);
            //$scope.validated = 0;
            //var elmnt = document.getElementById("first-content");
            //elmnt.scrollIntoView();

            var count = 1;
            var firstElement = null;
            var vs = true;
            while(document.getElementById("questionSection"+count) != null){
                 
                 if(vs && (($scope.preguntas[count] == undefined) || ($scope.respuestas[count] === null))){
                    firstElement = document.getElementById("questionSection"+(count));
                    vs = false;
                 }
                
                count++;
            }

            if(!vs){
                $scope.activateValidations = 1;
                firstElement.scrollIntoView();
            }

            $scope.totalPreguntas = count;

            return 1;
        }

        return 0;
      }

    $scope.saveInfo = function() {
        
        $scope.sending = true;
        
        //console.log("¡EXITO!");
        //console.log(Object.keys($scope.preguntas).length);
        //console.log(Object.keys($scope.preguntas));
        //console.log($scope.preguntas);

        var respuestas = Object.keys($scope.preguntas);
        var respuestas_seleccionadas = ['0'];
        var ponderaciones = ['0'];
        var comentarios = ['0'];
        //console.log("Tamaño respuestas:"+respuestas.length);
        //console.log(respuestas);
        for (var i = 1; i <= respuestas.length ; i++) {
            //console.log("---"+i);
            if (!(typeof respuestas[i-1] === 'undefined' || respuestas[i-1] === null)) {
                //console.log("Pregunta: "+i);
                //console.log("Respuesta: "+document.getElementById("p"+i+"r"+$scope.preguntas[i]).value);
                //console.log("Respuesta "+"p"+i+"r"+$scope.preguntas[i]);
                respuestas_seleccionadas.push(document.getElementById("p"+i+"r"+$scope.preguntas[i]).value);
                ponderaciones.push($scope.preguntas[i]);

                comentarios.push($scope.no_aplica[i]+".");
                
            }
        }
        
        // Saving quiz
        
        
        
        var formData = new FormData();
        
        formData.append("_token", document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
        
        // General Info
        
        formData.append("gi_nombre", vm.generalInfo.nombre);
        formData.append("gi_razonsocial", vm.generalInfo.razon_social);
        formData.append("gi_rfc", vm.generalInfo.rfc);
        formData.append("gi_clasificacion", $scope.selectedClasificacion.selected.id);
        formData.append("gi_fechaconstitucion", document.getElementById("inputDateConstitution").value);
        formData.append("gi_fechaoperacion", document.getElementById("inputDateOperation").value);
        formData.append("gi_tipopropiedad", $scope.selectedPropertyType.selected.id);
        formData.append("gi_comentarios", vm.generalInfo.comentarios);
        formData.append("gi_calle", vm.generalInfo.calle);
        formData.append("gi_numero", vm.generalInfo.numero);
        formData.append("gi_colonia", vm.generalInfo.colonia);
        formData.append("gi_codigopostal", vm.generalInfo.codigo_postal);
        //formData.append("gi_pais", vm.generalInfo.pais);
        //formData.append("gi_estado", vm.generalInfo.estado);
        formData.append("gi_ciudad", $scope.selectedCity.selected.id);
        formData.append("gi_telefonooficina", vm.generalInfo.telefono_oficina);
        formData.append("gi_sitioweb", vm.generalInfo.sitio_web);
        formData.append("gi_email", vm.generalInfo.email);
        formData.append("gi_nombrecontacto", vm.generalInfo.nombre_contacto);
        formData.append("gi_telefonocontacto", vm.generalInfo.telefono_contacto);
        formData.append("gi_emailcontacto", vm.generalInfo.email_contacto);
        
        // About Us
        
        formData.append("au_mision", document.getElementById("inputMision").value);
        formData.append("au_vision", document.getElementById("inputVision").value);
        formData.append("au_valores", document.getElementById("inputValores").value);
        formData.append("au_brevehistoria", document.getElementById("inputBreveHistoria").value);
        formData.append("au_premiosreconocimientos", document.getElementById("inputPremiosReconocimientos").value);
        
        // Responses
        
        formData.append("quiz_responses", JSON.stringify(respuestas_seleccionadas));
        formData.append("quiz_weighings", JSON.stringify(ponderaciones));
        formData.append("quiz_comments", JSON.stringify(comentarios));
        
        $http.post('quiz/store_responses_quiz', formData, {
            transformRequest: angular.identity,
            headers: {'Content-Type': undefined}
        })
        .success(function (response) {
            //alert('sent OK');
            //console.log(response);
            //$scope.sending = false;
            $rootScope.user.has_quiz_resolved = 1;
            //getAlert('theme/success_modal/Solicitud enviada correctamente');
            resetForm("company.information");
        })
        .error(function (response) {
            //alert('error sending.');
            console.log(response);
            //$scope.sending = false;
            //getAlert('theme/danger_modal/Falla al enviar la solicitud');
        });
        
    };
  
/*--------------------------------------------------------------------------------------------------*/      
      $scope.startFormCompany = function() {
            resetForm("company.start_process");
      };      
      
/*--------------------------------------------------------------------------------------------------*/
    
    function resetForm(stateName) {
        if ($state.is(stateName)) {
            $state.reload();
        } else {
            $state.go(stateName);
        }
    }
      
    function getAlert(page, size){
        $uibModal.open({
            animation: true,
            templateUrl: page,
            size: size,
            resolve: {
              /*items: function () {
                return $scope.items;
              }*/
            }
        });
    }
      
    $scope.progressFunction = function() {
        return $timeout(function() {}, 3000);
    };
      
/*--------------------------------------------------------------------------------------------------*/      
      
  }

})();