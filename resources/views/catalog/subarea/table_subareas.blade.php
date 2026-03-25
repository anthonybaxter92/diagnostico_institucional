
<div class="horizontal-scroll">
  <div class="form-group select-page-size-wrap ">
    <label>Filas por p&aacute;gina
      <select class="form-control selectpicker show-tick" title="Rows on page" selectpicker
              ng-model="subareas_table.tamanioTablaSubareas" ng-options="i for i in [5,10,15,20,25]">
      </select>
    </label>
  </div>
  <table class="table table-hover table-condensed" st-table="subareas_table.listaSubareas" st-safe-src="subareas_table.listaSA">
    <thead>
    <tr class="sortable ">
      <!--<th class="table-id" st-sort="id" st-sort-default="false">#</th>-->
      <th st-sort="name">Nombre</th>
      <th st-sort="name">Área</th>
      <th st-sort="">Opciones</th>
    </tr>

    </thead>
    <tbody>
    <tr ng-repeat="sa in subareas_table.listaSubareas" ng-click="" class="row-table">
      <td>@{{sa.name}}</td>
        <td>@{{sa.area}}</td>
        <td>
            <button class="status-button btn btn-xs btn-success">Editar</button>
            <button class="status-button btn btn-xs btn-warning">Deshabilitar</button>
        </td>
    </tr>
    </tbody>
    <tfoot>
    <tr>
      <td colspan="6" class="text-center">
        <div st-pagination="" st-items-by-page="subareas_table.tamanioTablaSubareas" st-displayed-pages="5"></div>
      </td>
    </tr>
    </tfoot>
  </table>

    <div ng-if="(subareas_table.listaSubareas.length == 0) && listaSubareas_loaded" class="alert bg-warning text-center">
        <h4><i class="fa fa-exclamation-triangle"></i> Sin datos para mostrar</h4>
    </div>
    <div ng-if="(subareas_table.listaSubareas.length == 0) && !listaSubareas_loaded" class="alert bg-info text-center">
        <h4><i class="fa fa-spinner fa-spin"></i> Cargando datos ...</h4>
    </div>
