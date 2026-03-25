
<!-- todo: remove whole block -->
<div ba-panel>
  <div class="section-block">
    <h1>Bienvenido al Portal de Evaluación Resiliencia</h1>
  </div>
    
    <div ng-if="user.has_quiz_resolved==1">
        <div class="section-block">
            <!--<p>Gracias por realizar tu evaluación</p>-->
           
           <!--<p>Gracias por haber contestado la Evaluación Institucional.</p>-->

           <p>Tus resultados ya estan registrados</p>
              
        </div>
        <div class="section-block">
            <div class="button-wrapper"><button type="button" class="btn btn-info btn-raised" ng-show="showResult == 0" ng-click="showResultsQuiz()">Ver Resultados</button></div>
        </div>
        <div class="separator"></div>
        <div ng-show="showResult == 1">
        <div class="section-block">
            <!--<p>Gracias por realizar tu evaluación</p>-->
            <div class="alert bg-success" style="width: 100%;">

                <h4>Los resultados de tu institución podrán mostrarse en tres niveles: </h4>
                
            </div>
            </div>
            <div class="row">
                <div class="col-md-12">
            <h2>NIVEL DE FORTALECIMIENTO DE LA INSTITUCIÓN</h2>
            </div>
            <div class="col-md-3">
                <div class="input-group level-1">
                    <h4>1 - 1.99</h4>
                    <h5>En Proceso de Fortalecimiento</h5>
                    <span class="input-group-addon input-group-addon-danger addon-right" id="">
                        <img src="{{ URL::to('assets/img/roja.png') }}" width="50px">
                    </span>

                </div>
                <div class="input-group level-2">
                    <h4>2-2.99</h4>
                    <h5>En Desarrollo</h5>
                    <span class="input-group-addon input-group-addon-warning addon-right" id="">
                        <img src="{{ URL::to('assets/img/amarilla.png') }}" width="50px">
                    </span>
                </div>
                <div class="input-group level-3">
                    <h4>3</h4>
                    <h5>Óptimo</h5>
                    <span class="input-group-addon input-group-addon-success addon-right" id="">
                        <img src="{{ URL::to('assets/img/verde.png') }}" width="50px">
                    </span>
                </div>

            </div>
            </div>
            <div class="separator"></div>
            <div class="section-block">
                <div class="alert bg-warning" style="width: 100%;">

                <h4>A continuación mostramos los resultados que tu institución obtuvo por área, así como de manera global. De esta manera se cuenta ya con una radiografía de dónde se ubica tu institución en cuanto a nivel de profesionalización y en en qué aspectos se requiere acciones de mejora.</h4>
                
            </div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <div class="input-group">
                        <h3>Total</h3>
                        <span class="input-group-addon addon-right" id=""><h3>@{{promedioFinal}}</h3>
                            <img ng-show="promedioFinal < 1.99" src="{{ URL::to('assets/img/roja.png') }}" width="40px">
                            <img ng-show="(promedioFinal > 2.00) && (promedioFinal < 2.99)" src="{{ URL::to('assets/img/amarilla.png') }}" width="40px">
                            <img ng-show="promedioFinal == 3.00" src="{{ URL::to('assets/img/verde.png') }}" width="40px">
                        </span>
                    </div>
                </div>
            </div>
            <div class="separator"></div>
            <div class="row" >
              <div class="col-md-8" ng-repeat="areas in resultsEvaluation">
                  <div class="input-group alert bg-primary" >
                      <h3>@{{areas.name}}</h3>

                      <span class="input-group-addon addon-right" id="">@{{areas.promedio_area}}
                          <img ng-show="areas.promedio_area < 1.99" src="{{ URL::to('assets/img/roja.png') }}" width="40px">
                          <img ng-show="(areas.promedio_area > 2.00) && (areas.promedio_area < 2.99)" src="{{ URL::to('assets/img/amarilla.png') }}" width="40px">
                          <img ng-show="areas.promedio_area == 3.00" src="{{ URL::to('assets/img/verde.png') }}" width="40px">
                      </span>
                      <!--<span class="input-group-addon  addon-right" ng-class="{input-group-addon-success : areas.promedio_area == 3, input-group-addon-warning : ((areas.promedio_area <= 2.99) && (areas.promedio_area >= 2)), input-group-addon-warning : ((areas.promedio_area <= 1.99) && (areas.promedio_area >= 1))}" id="">@{{areas.promedio_area}}</span>-->
                  </div>
                  <div class="col-md-12" ng-repeat="subareas in areas.subareas">
                      <div class="input-group alert bg-shiraz">
                          <h4>@{{subareas.name}}</h4>
                          <span class="input-group-addon addon-right" id="">@{{subareas.promedio_subarea}}</span>
                      </div>
                  </div>
              </div>
            </div>
            <div class="separator"></div>
            <div class="row" >
                <div class="section-block">
                  <div class="alert bg-success" style="width: 100%;">
                      <h4>Esta información será revisada por el Consejo de Resiliencia quien en breve se contactará para la asignación de videos de capacitación y mejora continua en la Universidad del Bien. </h4>
                      <h4>Gracias por haber contestado la Diagnostico Institucional</h4>
                  </div>
                </div>
            </div>
            <div class="separator"></div>
            <div class="row">
              <div class="col-md-12">
                <h2> ALINEACION DE DIAGNOSTICO A CONTENIDO OFRECIDO</h2>

                <img src="{{ URL::to('assets/img/alineacion.png') }}" alt="" width="600" height="900">
              </div>
            </div>
        </div>
        
    </div>
    
  <div ng-if="user.has_quiz_resolved==0">
        <div class="section-block">
            <!--<p>A continuación se describen los pasos a seguir para concluir el registro:</p>-->
            <p>A continuación éste es el mapa conceptual que te muestra los pasos a seguir para realizar el diagnóstico institucional, da click en el botón <b>¡Comenzar!</b></p>
        </div>

      <div class="separator"></div>
      
      <div class="section-block btns-same-width-lg">
            <div class="button-wrapper">
                <button type="button" class="btn btn-info btn-lg" ng-click="startFormCompany()">¡Comenzar!</button>
            </div>
      </div>
      
      <section id="cd-timeline" class="cd-container cssanimations" ng-controller="CompanyModuleCtrl">
        <div class="cd-timeline-block">
          <div class="cd-timeline-img">
            <div class="kameleon-icon with-round-bg warning"><img ng-src="@{{::( 'Tower' | kameleonImg )}}"></div>
          </div>

          <div class="cd-timeline-content paso-1">
            <h5>Datos Generales</h5>

            <p></p>
            <span class="cd-date">Paso 1</span>
          </div>
        </div>

        <div class="cd-timeline-block">
          <div class="cd-timeline-img">
            <div class="kameleon-icon with-round-bg danger"><img ng-src="@{{::( 'Mind-Map-Paper' | kameleonImg )}}"></div>
          </div>

          <div class="cd-timeline-content paso-2">
            <h5>Quiénes Somos</h5>

            <p></p>
            <span class="cd-date">Paso 2</span>
          </div>
        </div>

        <div class="cd-timeline-block">
          <div class="cd-timeline-img">
            <div class="kameleon-icon with-round-bg primary"><img ng-src="@{{::( 'Laptop-Signal' | kameleonImg )}}"></div>
          </div>

          <div class="cd-timeline-content paso-3">
            <h5>Evaluación</h5>

            <p></p>
            <span class="cd-date">Paso 3</span>
          </div>
        </div>

        <div class="cd-timeline-block">
          <div class="cd-timeline-img">
            <div class="kameleon-icon with-round-bg warning"><img ng-src="@{{::( 'Checklist' | kameleonImg )}}"></div>
          </div>

          <div class="cd-timeline-content paso-4">
            <h5>Resultados</h5>

            <p></p>
            <span class="cd-date">Paso 4</span>
          </div>
        </div>

      </section>

      <!--<div class="section-block">
            <div class="button-wrapper"><button type="button" class="btn btn-default btn-raised" ng-click="startFormCompany()">Iniciar</button></div>
      </div>-->
  </div>
    
</div>