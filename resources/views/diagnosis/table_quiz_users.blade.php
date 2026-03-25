
<div class="horizontal-scroll">
  <div class="form-group select-page-size-wrap ">
    <label>Filas por p&aacute;gina
      <select class="form-control selectpicker show-tick" title="Rows on page" selectpicker
              ng-model="usuarios_table.tamanioTablaListaUsuarios" ng-options="i for i in [5,10,15,20,25]">
      </select>
    </label>
  </div>
  <table class="table table-hover table-condensed" st-table="usuarios_table.listaUsuarios" st-safe-src="usuarios_table.listaU">
    <thead>
    <tr class="sortable ">
      <!--<th class="table-id" st-sort="id" st-sort-default="false">#</th>-->
      <th st-sort="name">Nombre</th>
      <th st-sort="institution">Institución</th>
      <th st-sort="status">Estatus encuesta</th>
    </tr>

    </thead>
    <tbody>
    <tr ng-repeat="ur in usuarios_table.listaUsuarios" ng-click="showQuiz(ur.id)" class="row-table">
      <td>@{{ur.name}}</td>
      <td>@{{ur.institution}}</td>
        <td>
            <button class="status-button btn btn-xs btn-success" ng-if="ur.status_quiz==1">Realizado</button>
            <button class="status-button btn btn-xs btn-warning" ng-if="ur.status_quiz==0">Sin completar</button>
        </td>
    </tr>
    </tbody>
    <tfoot>
    <tr>
      <td colspan="6" class="text-center">
        <div st-pagination="" st-items-by-page="usuarios_table.tamanioTablaListaUsuarios" st-displayed-pages="5"></div>
      </td>
    </tr>
    </tfoot>
  </table>

    <div ng-if="(cursos_table.listaUsuarios.length == 0) && listaUsuarios_loaded" class="alert bg-warning text-center">
        <h4><i class="fa fa-exclamation-triangle"></i> Sin datos para mostrar</h4>
    </div>
    <div ng-if="(cursos_table.listaUsuarios.length == 0) && !listaUsuarios_loaded" class="alert bg-info text-center">
        <h4><i class="fa fa-spinner fa-spin"></i> Cargando datos ...</h4>
    </div>

</div>