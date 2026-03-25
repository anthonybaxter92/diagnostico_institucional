<div class="widgets">

    <div class="row">
        <div class="col-md-12">
            <div ba-panel ba-panel-title="Información General" ba-panel-class="with-scroll">
                <ba-wizard>
                    <ba-wizard-step title="Datos Generales" form="vm.generalInfoForm">
                        <form name="vm.generalInfoForm" novalidate>
                            <div class="row">
                                <div class="col-md-12">
                                    <h3>Datos Generales</h3>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group has-feedback"
                                         ng-class="{'has-error': vm.generalInfoForm.nombre.$invalid && (vm.generalInfoForm.nombre.$dirty || vm.generalInfoForm.$submitted)}">
                                        <label for="nombre">Nombre</label>
                                        <input type="text" class="form-control" id="nombre" name="nombre" placeholder="" ng-model="vm.generalInfo.nombre" required>
                                        <span class="help-block error-block basic-block">Requerido</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group" ng-class="{'has-error': vm.generalInfoForm.razon_social.$invalid && (vm.generalInfoForm.razon_social.$dirty || vm.generalInfoForm.$submitted)}">
                                        <label for="razon_social">Razón Social</label>
                                        <input type="text" class="form-control" id="razon_social" name="razon_social" placeholder="" ng-model="vm.generalInfo.razon_social" required>
                                        <span class="help-block error-block basic-block">Requerido</span>
                                    </div>
                                </div>
                            
                                <div class="col-md-12">
                                    <h3>Información</h3>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group has-feedback"
                                         ng-class="{'has-error': vm.generalInfoForm.rfc.$invalid && (vm.generalInfoForm.rfc.$dirty || vm.generalInfoForm.$submitted)}">
                                        <label for="rfc">RFC</label>
                                        <input type="text" class="form-control" id="rfc" name="rfc" placeholder="" ng-model="vm.generalInfo.rfc" required>
                                        <span class="help-block error-block basic-block">Requerido</span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="clasificacion">Clasificación</label>
                                        <ui-select ng-model="selectedClasificacion.selected"
                                           class="btn-group bootstrap-select form-control"
                                           ng-disabled="false"
                                           append-to-body="true"
                                           search-enabled="false">
                                          <ui-select-match placeholder="Seleccionar">
                                            <span> @{{$select.selected.name}}</span>
                                          </ui-select-match>
                                          <ui-select-choices repeat="standardClasificacion in standardSelectClasificacion | filter: $select.search">
                                            <span ng-bind-html="standardClasificacion.name"></span>
                                          </ui-select-choices>
                                        </ui-select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group" ng-controller="CompanyModuleCtrl">
                                        <label for="">Fecha de Constitución</label>
                                        <!--<label>Selected date is: <em>@{{dt | date:'fullDate' }}</em></label>-->
                                        <p class="input-group">
                                            <input type="text" class="form-control" id="inputDateConstitution" uib-datepicker-popup="@{{format}}" datepicker-options="options" ng-model="dt1" is-open="opened1" ng-required="true" close-text="Close" alt-input-formats="altInputFormats" show-button-bar="false" />
                                          <span class="input-group-btn">
                                            <button type="button" class="btn btn-default" ng-click="open1()"><i class="glyphicon glyphicon-calendar"></i></button>
                                          </span>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group" ng-controller="CompanyModuleCtrl">
                                        <label for="">Inicio de Operación</label>
                                        <!--<label>Selected date is: <em>@{{dt | date:'fullDate' }}</em></label>-->
                                        <p class="input-group">
                                            <input type="text" class="form-control" id="inputDateOperation" uib-datepicker-popup="@{{format}}" datepicker-options="options" ng-model="dt2" is-open="opened2" ng-required="true" close-text="Close" alt-input-formats="altInputFormats" show-button-bar="false" />
                                          <span class="input-group-btn">
                                            <button type="button" class="btn btn-default" ng-click="open2()"><i class="glyphicon glyphicon-calendar"></i></button>
                                          </span>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="clasificacion">Tipo de Propiedad</label>
                                        <ui-select ng-model="selectedPropertyType.selected"
                                           class="btn-group bootstrap-select form-control"
                                           ng-disabled="false"
                                           append-to-body="true"
                                           search-enabled="false">
                                          <ui-select-match placeholder="Seleccionar">
                                            <span> @{{$select.selected.name}}</span>
                                          </ui-select-match>
                                          <ui-select-choices repeat="standardPropertyType in standardSelectPropertyType | filter: $select.search">
                                            <span ng-bind-html="standardPropertyType.name"></span>
                                          </ui-select-choices>
                                        </ui-select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group" ng-class="{'has-error': vm.generalInfoForm.comentarios.$invalid && (vm.generalInfoForm.comentarios.$dirty || vm.generalInfoForm.$submitted)}">
                                        <label for="razon_social">Comentarios</label>
                                        <input type="text" class="form-control" id="comentarios" name="comentarios" placeholder="" ng-model="vm.generalInfo.comentarios" required>
                                        <span class="help-block error-block basic-block">Requerido</span>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <h3>Dirección</h3>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group has-feedback"
                                         ng-class="{'has-error': vm.generalInfoForm.calle.$invalid && (vm.generalInfoForm.calle.$dirty || vm.generalInfoForm.$submitted)}">
                                        <label for="calle">Calle</label>
                                        <input type="text" class="form-control" id="calle" name="calle" placeholder="" ng-model="vm.generalInfo.calle" required>
                                        <span class="help-block error-block basic-block">Requerido</span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group has-feedback"
                                         ng-class="{'has-error': vm.generalInfoForm.numero.$invalid && (vm.generalInfoForm.numero.$dirty || vm.generalInfoForm.$submitted)}">
                                        <label for="numero">Número</label>
                                        <input type="text" class="form-control" id="numero" name="numero" placeholder="" ng-model="vm.generalInfo.numero" required>
                                        <span class="help-block error-block basic-block">Requerido</span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group has-feedback"
                                         ng-class="{'has-error': vm.generalInfoForm.colonia.$invalid && (vm.generalInfoForm.colonia.$dirty || vm.generalInfoForm.$submitted)}">
                                        <label for="colonia">Colonia</label>
                                        <input type="text" class="form-control" id="colonia" name="colonia" placeholder="" ng-model="vm.generalInfo.colonia" required>
                                        <span class="help-block error-block basic-block">Requerido</span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group has-feedback"
                                         ng-class="{'has-error': vm.generalInfoForm.codigo_postal.$invalid && (vm.generalInfoForm.codigo_postal.$dirty || vm.generalInfoForm.$submitted)}">
                                        <label for="codigo_postal">Código Postal</label>
                                        <input type="text" class="form-control" id="codigo_postal" name="codigo_postal" placeholder="" ng-model="vm.generalInfo.codigo_postal" required>
                                        <span class="help-block error-block basic-block">Requerido</span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group has-feedback"
                                         ng-class="{'has-error': vm.generalInfoForm.pais.$invalid && (vm.generalInfoForm.pais.$dirty || vm.generalInfoForm.$submitted)}">
                                        <label for="pais">País</label>
                                        <input type="text" class="form-control" id="pais" name="pais" placeholder="México" ng-model="vm.generalInfo.pais" disabled>
                                        <span class="help-block error-block basic-block">Requerido</span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group has-feedback"
                                         ng-class="{'has-error': vm.generalInfoForm.estado.$invalid && (vm.generalInfoForm.estado.$dirty || vm.generalInfoForm.$submitted)}">
                                        <label for="estado">Estado</label>
                                        <input type="text" class="form-control" id="estado" name="estado" placeholder="Nuevo León" ng-model="vm.generalInfo.estado" disabled>
                                        <span class="help-block error-block basic-block">Requerido</span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="clasificacion">Ciudad</label>
                                        <ui-select ng-model="selectedCity.selected"
                                           class="btn-group bootstrap-select form-control"
                                           ng-disabled="false"
                                           append-to-body="true"
                                           search-enabled="false">
                                          <ui-select-match placeholder="Seleccionar">
                                            <span> @{{$select.selected.name}}</span>
                                          </ui-select-match>
                                          <ui-select-choices repeat="standardCity in standardSelectCity | filter: $select.search">
                                            <span ng-bind-html="standardCity.name"></span>
                                          </ui-select-choices>
                                        </ui-select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group has-feedback"
                                         ng-class="{'has-error': vm.generalInfoForm.telefono_oficina.$invalid && (vm.generalInfoForm.telefono_oficina.$dirty || vm.generalInfoForm.$submitted)}">
                                        <label for="telefono_oficina">Teléfono Oficina</label>
                                        <input type="text" class="form-control" id="telefono_oficina" name="telefono_oficina" placeholder="" ng-model="vm.generalInfo.telefono_oficina" required>
                                        <span class="help-block error-block basic-block">Requerido</span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    {{--<div class="form-group has-feedback"
                                         ng-class="{'has-error': vm.generalInfoForm.sitio_web.$invalid && (vm.generalInfoForm.sitio_web.$dirty || vm.generalInfoForm.$submitted)}">
                                        <label for="sitio_web">Sitio Web</label>
                                        <input type="text" class="form-control" id="sitio_web" name="sitio_web" placeholder="" ng-model="vm.generalInfo.sitio_web" required>
                                        <span class="help-block error-block basic-block">Requerido</span>
                                    </div>--}}

                                    <div class="form-group has-feedback">
                                        <label for="sitio_web">Sitio Web</label>
                                        <input type="text" class="form-control" id="sitio_web" name="sitio_web" placeholder="" ng-model="vm.generalInfo.sitio_web">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group has-feedback"
                                         ng-class="{'has-error': vm.generalInfoForm.email.$invalid && (vm.generalInfoForm.email.$dirty || vm.generalInfoForm.$submitted)}">
                                        <label for="email">Dirección de Correo Eléctronico</label>
                                        <input type="email" class="form-control" id="email" name="email" placeholder="" ng-model="vm.generalInfo.email" required>
                                        <span class="help-block error-block basic-block">Requerido</span>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <h3>Dirección de Contacto</h3>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group has-feedback"
                                         ng-class="{'has-error': vm.generalInfoForm.nombre_contacto.$invalid && (vm.generalInfoForm.nombre_contacto.$dirty || vm.generalInfoForm.$submitted)}">
                                        <label for="nombre_contacto">Nombre de Contacto</label>
                                        <input type="text" class="form-control" id="nombre_contacto" name="nombre_contacto" placeholder="" ng-model="vm.generalInfo.nombre_contacto" required>
                                        <span class="help-block error-block basic-block">Requerido</span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group has-feedback"
                                         ng-class="{'has-error': vm.generalInfoForm.telefono_contacto.$invalid && (vm.generalInfoForm.telefono_contacto.$dirty || vm.generalInfoForm.$submitted)}">
                                        <label for="telefono_contacto">Teléfono de Contacto</label>
                                        <input type="text" class="form-control" id="telefono_contacto" name="telefono_contacto" placeholder="" ng-model="vm.generalInfo.telefono_contacto" required>
                                        <span class="help-block error-block basic-block">Requerido</span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group has-feedback"
                                         ng-class="{'has-error': vm.generalInfoForm.email_contacto.$invalid && (vm.generalInfoForm.email_contacto.$dirty || vm.generalInfoForm.$submitted)}">
                                        <label for="email_contacto">Email de Contacto</label>
                                        <input type="email" class="form-control" id="email_contacto" name="email_contacto" placeholder="" ng-model="vm.generalInfo.email_contacto" required>
                                        <span class="help-block error-block basic-block">Requerido</span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </ba-wizard-step>
                    <ba-wizard-step title="Quiénes Somos" form="vm.aboutUsForm">
                        <form name="vm.aboutUsForm" novalidate>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group has-feedback"
                                         ng-class="{'has-error': vm.aboutUsForm.mision.$invalid && (vm.aboutUsForm.mision.$dirty || vm.aboutUsForm.$submitted)}">
                                        <label for="mision">Misión</label>
                                        <textarea placeholder="" class="form-control" id="inputMision" ng-model="vm.aboutUs.mision" rows="5" ng-required=""></textarea>
                                        <span class="help-block error-block basic-block">Requerido</span>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group has-feedback"
                                         ng-class="{'has-error': vm.aboutUsForm.vision.$invalid && (vm.aboutUsForm.vision.$dirty || vm.aboutUsForm.$submitted)}">
                                        <label for="vision">Visión</label>
                                        <textarea placeholder="" class="form-control" id="inputVision" ng-model="vm.aboutUs.vision" rows="5" ng-required=""></textarea>
                                        <span class="help-block error-block basic-block">Requerido</span>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group has-feedback"
                                         ng-class="{'has-error': vm.aboutUsForm.valores.$invalid && (vm.aboutUsForm.valores.$dirty || vm.aboutUsForm.$submitted)}">
                                        <label for="valores">Valores</label>
                                        <textarea placeholder="" class="form-control" id="inputValores" ng-model="vm.aboutUs.valores" rows="5" ng-required=""></textarea>
                                        <span class="help-block error-block basic-block">Requerido</span>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group has-feedback"
                                         ng-class="{'has-error': vm.aboutUsForm.breve_historia.$invalid && (vm.aboutUsForm.breve_historia.$dirty || vm.aboutUsForm.$submitted)}">
                                        <label for="breve_historia">Breve Historia</label>
                                        <textarea placeholder="" class="form-control" id="inputBreveHistoria" ng-model="vm.aboutUs.breve_historia" rows="15" ng-required=""></textarea>
                                        <span class="help-block error-block basic-block">Requerido</span>
                                    </div>
                                </div><div class="col-md-12">
                                    <div class="form-group has-feedback"
                                         ng-class="{'has-error': vm.aboutUsForm.premios_reconocimientos.$invalid && (vm.aboutUsForm.premios_reconocimientos.$dirty || vm.aboutUsForm.$submitted)}">
                                        <label for="premios_reconocimientos">Premios y Reconocimientos como Organización</label>
                                        <textarea placeholder="" class="form-control" id="inputPremiosReconocimientos" ng-model="vm.aboutUs.premios_reconocimientos" rows="5" ng-required=""></textarea>
                                        <span class="help-block error-block basic-block">Requerido</span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </ba-wizard-step>
                    <ba-wizard-step title="Evaluación"  form="vm.evaluation">
                        <form name="vm.evaluation" ng-submit="submit()" novalidate>
                            <div class="row">
                                <div class="col-md-12 section-block upper-text bold-text ">
                                    <!--<p>Cada área contiene una serie de preguntas con tres opciones de respuesta, mismas que deberán de ser respondidas de acuerdo a la opción que más se apegue a tu organización. Cada respuesta contiene varias situaciones en la que se puede encontrar tu organización. RECUERDA responder la opción que MAS se apegue a la realidad institucional. En caso de que consideres que algo no aplica o hay información importante para agregar, al final contaras con un recuadro para comentarios adicionales para agregar lo que consideres importante en relación al área que estas contestando.</p>-->
                                    
                                    <ul class="blur">
                                      <li>Cada área contiene una serie de preguntas con tres opciones de respuesta, mismas que deberán de ser respondidas de acuerdo a la opción que más se apegue a tu organización.</li>
                                      <li>Cada respuesta contiene varias situaciones en la que se puede encontrar tu organización.</li>
                                      <li>RECUERDA responder la opción que MAS se apegue a la realidad institucional.</li>
                                      <li>En caso de que consideres que algo no aplica o hay información importante para agregar, al final contarás con un recuadro para comentarios adicionales para agregar lo que consideres importante en relación al área que estas contestando.</li>
                                    </ul>
                                    
                                </div>
                            </div>
                            
                            <div class="separator"></div>
                            
                            <!--<div class="separator"></div>-->
                            <div id="first-content" ng-class="{'separator': validateForm()}"></div>
                            <div class="row">
                                <div class="col-md-12" ng-repeat="areas in quiz">
                                    <br>
                                    <div class="alert bg-primary" style="width: 100%; margin-bottom: 0px;">
                                        <h3>@{{areas.name}}</h3>
                                    </div>    
                                    <div class="col-md-12" ng-repeat="subareas in areas.subareas">
                                        <div class="alert bg-warning" style="width: 100%; margin-bottom: 0px;">
                                            <h4>@{{subareas.name}}</h4>
                                        </div>
                                        <div class="col-md-12" ng-repeat="questions in subareas.questions" >
                                          <div id="questionSection@{{questions.id}}">
                                            </div>
                                            {{--<div style="margin-bottom: 90px;" ng-show="activateValidations">
                                            </div>--}}
                                            <div class="alert bg-danger" style="width: 100%; margin-bottom: 0px;">
                                                <h5>@{{questions.name}}</h5>
                                            </div>
                                            <div class="col-md-12" ng-repeat="responses in questions.responses">
                                                <div class="radio-inline custom-radio has-feedback">
                                                  <input type="radio" id="question@{{questions.id}}" name="question@{{questions.id}}"  ng-model="preguntas[questions.id]" value="@{{responses.number}}" ng-click="nextQuestion(questions.id)" required>
                                                    <!--<input type="radio" id="question@{{questions.id}}" name="question@{{questions.id}}" id="question@{{questions.id}}response@{{$index}}" ng-model="vm.evaluation.qr[questions.id]" value="@{{responses.number}}" required>-->
                                                    
                                                  <input type="hidden" id="p@{{questions.id}}r@{{responses.number}}" value="@{{responses.id}}">
                                                    <!--<p ng-class="{'has_erro_qq': vm.evaluation.$submitted}">@{{responses.name}}</p>-->
                                                    <p ng-class="{'has_erro_qq': (preguntas[questions.id] == undefined) && vm.evaluation.$submitted}">@{{responses.name}}</p>
                                                </div>
                                                {{--<div class="radio-inline custom-radio has-feedback" ng-class="{'has-error': (no_aplica[questions.id]==null) && vm.evaluation.$submitted}" ng-if="responses.number==0">
                                                    <input type="text" class="form-control" id="na@{{questions.id}}" name="na@{{questions.id}}" placeholder="" value="" ng-show="preguntas[questions.id] == 0" ng-model="no_aplica[questions.id]" ng-required="preguntas[questions.id] == 0">
                                                </div>--}}

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            {{--<div class="row accordions-row">
                                <uib-accordion>
                                    <uib-accordion-group heading="@{{areas.name}}" panel-class="panel-primary bootstrap-panel accordion-panel" ng-repeat="areas in quiz">
                                        <div class="col-md-12" >
                                            <br>
                                            <!--<h3>@{{areas.name}}</h3>-->
                                            
                                                <uib-accordion>
                                                    
                                                    <uib-accordion-group heading="@{{subareas.name}}" panel-class="panel-warning bootstrap-panel accordion-panel panel-default" ng-repeat="subareas in areas.subareas">
                                                    
                                                        <div class="col-md-12" >

                                                            <!--<h4>@{{subareas.name}}</h4>-->
                                                            <div class="col-md-12" ng-repeat="questions in subareas.questions">
                                                                <h5>@{{questions.name}}</h5>
                                                                <div class="col-md-12" ng-repeat="responses in questions.responses">
                                                                    <div class="radio-inline custom-radio has-feedback">
                                                                      <input type="radio" name="question@{{questions.id}}" id="question@{{questions.id}}response@{{$index}}" ng-model="preguntas[questions.id]" value="@{{responses.number}}" required>
                                                                      <input type="hidden" id="p@{{questions.id}}r@{{responses.number}}" value="@{{responses.id}}">
                                                                        <p>@{{responses.name}}</p>
                                                                    </div>
                                                                    <div class="radio-inline custom-radio has-feedback" ng-if="responses.number==0">
                                                                        <input type="text" class="form-control" id="na@{{questions.id}}" name="na@{{questions.id}}" placeholder="" value="" ng-show="preguntas[questions.id] == 0" ng-model="no_aplica[questions.id]"  >
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                        
                                                    </uib-accordion-group>
                                                    
                                                </uib-accordion>
                                            
                                        </div>
                                    </uib-accordion-group>

                                </uib-accordion>
                                
                            </div>--}}
                            
                            {{--<div class="row">
                                <div class="col-md-12" ng-repeat="areas in quiz">
                                    <br>
                                    <h3>@{{areas.name}}</h3>
                                    <div class="col-md-12" ng-repeat="subareas in areas.subareas">
                                        <h4>@{{subareas.name}}</h4>
                                        <div class="col-md-12" ng-repeat="questions in subareas.questions">
                                            <h5>@{{questions.name}}</h5>
                                            <div class="col-md-12" ng-repeat="responses in questions.responses">
                                                <div class="radio-inline custom-radio has-feedback">
                                                  <input type="radio" name="question@{{questions.id}}" id="question@{{questions.id}}response@{{$index}}" ng-model="preguntas[questions.id]" value="@{{responses.number}}" required>
                                                  <input type="hidden" id="p@{{questions.id}}r@{{responses.number}}" value="@{{responses.id}}">
                                                    <p>@{{responses.name}}</p>
                                                </div>
                                                <div class="radio-inline custom-radio has-feedback" ng-if="responses.number==0">
                                                    <input type="text" class="form-control" id="na@{{questions.id}}" name="na@{{questions.id}}" placeholder="" value="" ng-show="preguntas[questions.id] == 0" ng-model="no_aplica[questions.id]"  >
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>--}}
                            
                        </form>
                    </ba-wizard-step>
                    <ba-wizard-step title="Finalizar">
                        <form class="form-horizontal" name="vm.finishForm" novalidate>
                            <!--¡Excelente! Has completado el proceso de registro, ahora espera que el comite revise los resultados de tu evaluación y te asigne los videos correpondientes.-->
                            

                            <h3>¡Felicidades!</h3>

                            <!--<p>Haz completado el primer paso para poderte ayudar y conocer los resultados de tu evaluación. El Comité Directivo de Resiliencia analizará los mismos y te informará los pasos a seguir para fortalecer tu institución.</p>-->
                            
                            <p>Para poder apoyar en busca de la mejora continua de tu institución. El Comité Directivo de Resiliencia analizará los resultados y te informará los pasos a seguir para fortalecer tu institución en el área que lo requiera.</p>
                            
                            <h3>¡Muchas Gracias!</h3>

                            <br>
                            <br>
                            <br>
                            <div class="button-wrapper"><button type="button" class="btn btn-primary btn-raised" ng-click="saveInfo()">Enviar</button></div>
                        </form>
                    </ba-wizard-step>
                    <!--<ba-wizard-step title="Personal info" form="vm.personalInfoForm">
                        <form name="vm.personalInfoForm" novalidate>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group has-feedback"
                                         ng-class="{'has-error': vm.personalInfoForm.username.$invalid && (vm.personalInfoForm.username.$dirty || vm.personalInfoForm.$submitted)}">
                                        <label for="exampleUsername1">Username</label>
                                        <input type="text" class="form-control" id="exampleUsername1" name="username" placeholder="Username" ng-model="vm.personalInfo.username" required>
                                        <span class="help-block error-block basic-block">Required</span>
                                    </div>
                                    <div class="form-group" ng-class="{'has-error': vm.personalInfoForm.email.$invalid && (vm.personalInfoForm.email.$dirty || vm.personalInfoForm.$submitted)}">
                                        <label for="exampleInputEmail1">Email address</label>
                                        <input type="email" class="form-control" id="exampleInputEmail1" name="email" placeholder="Email" ng-model="vm.personalInfo.email" required>
                                        <span class="help-block error-block basic-block">Proper email required</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group" ng-class="{'has-error': vm.personalInfoForm.password.$invalid && (vm.personalInfoForm.password.$dirty || vm.personalInfoForm.$submitted)}">
                                        <label for="exampleInputPassword1">Password</label>
                                        <input type="password" class="form-control" id="exampleInputPassword1" name="password" placeholder="Password" ng-model="vm.personalInfo.password" required>
                                        <span class="help-block error-block basic-block">Required</span>
                                    </div>
                                    <div class="form-group"  ng-class="{'has-error': !vm.arePersonalInfoPasswordsEqual() && (vm.personalInfoForm.confirmPassword.$dirty || vm.personalInfoForm.$submitted)}">
                                        <label for="exampleInputConfirmPassword1">Confirm Password</label>
                                        <input type="password" class="form-control" id="exampleInputConfirmPassword1" name="confirmPassword" placeholder="Confirm Password" ng-model="vm.personalInfo.confirmPassword" required>
                                        <span class="help-block error-block basic-block">Passwords should match</span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </ba-wizard-step>-->
                    <!--<ba-wizard-step title="Product Info" form="vm.productInfoForm">
                        <form name="vm.productInfoForm" novalidate>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group has-feedback"
                                         ng-class="{'has-error': vm.productInfoForm.productName.$invalid && (vm.productInfoForm.productName.$dirty || vm.productInfoForm.$submitted)}">
                                        <label for="productName">Product name</label>
                                        <input type="text" class="form-control" id="productName" name="productName" placeholder="Product name" ng-model="vm.productInfo.productName" required>
                                        <span class="help-block error-block basic-block">Required</span>
                                    </div>
                                    <div class="form-group" ng-class="{'has-error': vm.productInfoForm.productId.$invalid && (vm.productInfoForm.productId.$dirty || vm.productInfoForm.$submitted)}">
                                        <label for="productId">Product id</label>
                                        <input type="text" class="form-control" id="productId" name="productId" placeholder="productId" ng-model="vm.productInfo.productId" required>
                                        <span class="help-block error-block basic-block">Required</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="productName">Category</label>
                                        <select class="form-control" title="Category" selectpicker>
                                            <option selected>Electronics</option>
                                            <option>Toys</option>
                                            <option>Accessories</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </ba-wizard-step>-->
                    <!--<ba-wizard-step title="Shipment"  form="vm.addressForm">
                        <form name="vm.addressForm" novalidate>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group has-feedback"
                                         ng-class="{'has-error': vm.addressForm.address.$invalid && (vm.addressForm.address.$dirty || vm.addressForm.$submitted)}">
                                        <label for="productName">Shipment address</label>
                                        <input type="text" class="form-control" id="address" name="address" placeholder="Shipment address" ng-model="vm.shipment.address" required>
                                        <span class="help-block error-block basic-block">Required</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="productName">Shipment method</label>
                                        <select class="form-control" title="Category" selectpicker>
                                            <option selected>Fast & expensive</option>
                                            <option>Cheap & free</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="checkbox">
                                <label class="custom-checkbox">
                                    <input type="checkbox">
                                    <span>Save shipment info</span>
                                </label>
                            </div>
                        </form>
                    </ba-wizard-step>-->
                    <!--<ba-wizard-step title="Finish">
                        <form class="form-horizontal" name="vm.finishForm" novalidate>
                            Congratulations! You have successfully filled the form!
                        </form>
                    </ba-wizard-step>-->
                </ba-wizard>
            </div>
        </div>
    </div>

</div>