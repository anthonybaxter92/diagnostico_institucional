<uib-tabset active="$tabSetStatus.activeTab">
      <uib-tab heading="Información General">
        <!--<p>
          Take up one idea. Make that one idea your life--think of it, dream of it, live on that idea. Let the brain,
          muscles, nerves, every part of your body, be full of that idea, and just leave every other idea alone. This is the
          way to success.
        </p>

        <p>
          People who succeed have momentum. The more they succeed, the more they want to succeed, and the more they find a
          way to succeed. Similarly, when someone is failing, the tendency is to get on a downward spiral that can even
          become a self-fulfilling prophecy.
        </p>

        <div class="text-center">
          <div class="kameleon-icon with-round-bg primary inline-icon"><img ng-src="@{{::( 'Shop' | kameleonImg )}}"></div>
          <div class="kameleon-icon with-round-bg primary inline-icon"><img ng-src="@{{::( 'Programming' | kameleonImg )}}"></div>
          <div class="kameleon-icon with-round-bg primary inline-icon"><img ng-src="@{{::( 'Dna' | kameleonImg )}}"></div>
        </div>

        <p>
          The reason most people never reach their goals is that they don't define them, or ever seriously consider them as
          believable or achievable. Winners can tell you where they are going, what they plan to do along the way, and who
          will be sharing the adventure with them.
        </p>-->
          
        <div>
        
            <div class="col-md-12">
                <h3>Datos Generales</h3>
            </div>
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="">Nombre</label>
                  <p>@{{quizResults.nombre}}</p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label for="">Razón Social</label>
                  <p>@{{quizResults.razon_social}}</p>
                </div>
              </div>
            </div>
            
            <div class="col-md-12">
                <h3>Información</h3>
            </div>
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="">RFC</label>
                  <p>@{{quizResults.rfc}}</p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label for="">Clasificación</label>
                  <p>@{{quizResults.clasificacion}}</p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label for="">Fecha de Constitución</label>
                  <p>@{{quizResults.fecha_constitucion}}</p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label for="">Inicio de Operación</label>
                  <p>@{{quizResults.inicio_operacion}}</p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label for="">Tipo de Propiedad</label>
                  <p>@{{quizResults.tipo_propiedad}}</p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label for="">Comentarios</label>
                  <p>@{{quizResults.comentarios}}</p>
                </div>
              </div>
            </div>
            
            <div class="col-md-12">
                <h3>Dirección</h3>
            </div>
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="">Calle</label>
                  <p>@{{quizResults.calle}}</p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label for="">Número</label>
                  <p>@{{quizResults.numero}}</p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label for="">Colonia</label>
                  <p>@{{quizResults.colonia}}</p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label for="">Ciudad</label>
                  <p>@{{quizResults.ciudad}}</p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label for="">Estado</label>
                  <p>@{{quizResults.estado}}</p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label for="">País</label>
                  <p>@{{quizResults.colonia}}</p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label for="">Código Postal</label>
                  <p>@{{quizResults.codigo_postal}}</p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label for="">Teléfono Oficina</label>
                  <p>@{{quizResults.telefono_oficina}}</p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label for="">Sitio Web</label>
                  <p>@{{quizResults.sitio_web}}</p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label for="">Dirección de Correo Eléctronico</label>
                  <p>@{{quizResults.correo_electronico}}</p>
                </div>
              </div>
            </div>
            
            <div class="col-md-12">
                <h3>Dirección de Contacto</h3>
            </div>
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="">Nombre de Contacto</label>
                  <p>@{{quizResults.nombre_contacto}}</p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label for="">Teléfono de Contacto</label>
                  <p>@{{quizResults.telefono_contacto}}</p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label for="">Email de Contacto</label>
                  <p>@{{quizResults.email_contacto}}</p>
                </div>
              </div>
            </div>
            
            <div class="col-md-12">
                <h3>Acerca de</h3>
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="form-group">
                  <label for="">Misión</label>
                  <p>@{{quizResults.mision}}</p>
                </div>
              </div>
              <div class="col-md-12">
                <div class="form-group">
                  <label for="">Visión</label>
                  <p>@{{quizResults.vision}}</p>
                </div>
              </div>
              <div class="col-md-12">
                <div class="form-group">
                  <label for="">Valores</label>
                  <p>@{{quizResults.valores}}</p>
                </div>
              </div>
              <div class="col-md-12">
                <div class="form-group">
                  <label for="">Breve Historia</label>
                  <p>@{{quizResults.breve_historia}}</p>
                </div>
              </div>
              <div class="col-md-12">
                <div class="form-group">
                  <label for="">Premios y Reconocimientos como Organización</label>
                  <p>@{{quizResults.premios}}</p>
                </div>
              </div>
            </div>
            
        </div>

  </uib-tab>
  <uib-tab heading="Resultados Diagnostico">
      <div class="row">
          <!--<div class="col-md-12" ng-repeat="areas in resultsEvaluation">
              <br>
              <h3>@{{areas.name}}</h3>
              <div class="col-md-12" ng-repeat="subareas in areas.subareas">
                  <h4>@{{subareas.name}}</h4>
              </div>
          </div>-->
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
      <div class="row">
                <div class="col-md-3">
                    <div class="input-group result">
                        <h3>Total</h3>
                        <span class="input-group-addon addon-right" id=""><h3>@{{promedioFinal}}</h3>
                            <img ng-show="promedioFinal < 1.99" src="{{ URL::to('assets/img/roja.png') }}" width="40px">
                            <img ng-show="(promedioFinal > 2.00) && (apromedioFinal < 2.99)" src="{{ URL::to('assets/img/amarilla.png') }}" width="40px">
                            <img ng-show="promedioFinal == 3" src="{{ URL::to('assets/img/verde.png') }}" width="40px">
                        </span>
                    </div>
                </div>
            </div>
      <div class="separator"></div>
      <div class="row">
        <div class="col-md-8" ng-repeat="areas in resultsEvaluation">
            <div class="input-group alert bg-primary" >
                <h3>@{{areas.name}}</h3>
                
                <span class="input-group-addon addon-right" id="">@{{areas.promedio_area}}
                    <img ng-show="areas.promedio_area < 1.99" src="{{ URL::to('assets/img/roja.png') }}" width="40px">
                    <img ng-show="areas.promedio_area > 2.00 && areas.promedio_area < 2.99" src="{{ URL::to('assets/img/amarilla.png') }}" width="40px">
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
  </uib-tab>
</uib-tabset>