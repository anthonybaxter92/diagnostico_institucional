
<div class="horizontal-scroll">
  <div class="form-group select-page-size-wrap ">
    <label>Filas por p&aacute;gina
      <select class="form-control selectpicker show-tick" title="Rows on page" selectpicker
              ng-model="property_types_table.tamanioTablaTiposPropiedad" ng-options="i for i in [5,10,15,20,25]">
      </select>
    </label>
  </div>
  <table class="table table-hover table-condensed" st-table="property_types_table.listaTiposPropiedad" st-safe-src="property_types_table.listaTP">
    <thead>
    <tr class="sortable ">
      <!--<th class="table-id" st-sort="id" st-sort-default="false">#</th>-->
      <th st-sort="name">Nombre</th>
      <th st-sort="">Opciones</th>
    </tr>

    </thead>
    <tbody>
    <tr ng-repeat="is in property_types_table.listaTiposPropiedad" ng-click="" class="row-table">
      <td>@{{is.name}}</td>
        <td>
            <button class="status-button btn btn-xs btn-success">Editar</button>
            <button class="status-button btn btn-xs btn-warning">Deshabilitar</button>
        </td>
    </tr>
    </tbody>
    <tfoot>
    <tr>
      <td colspan="6" class="text-center">
        <div st-pagination="" st-items-by-page="property_types_table.tamanioTablaTiposPropiedad" st-displayed-pages="5"></div>
      </td>
    </tr>
    </tfoot>
  </table>

    <div ng-if="(property_types_table.listaTiposPropiedad.length == 0) && listaTiposPropiedad_loaded" class="alert bg-warning text-center">
        <h4><i class="fa fa-exclamation-triangle"></i> Sin datos para mostrar</h4>
    </div>
    <div ng-if="(property_types_table.listaTiposPropiedad.length == 0) && !listaTiposPropiedad_loaded" class="alert bg-info text-center">
        <h4><i class="fa fa-spinner fa-spin"></i> Cargando datos ...</h4>
    </div>
