<form>
    <div class="col-md-6">
      <div class="form-group">
        <label for="name">Nombre</label>
        <input type="text" class="form-control" id="name" placeholder="">
      </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group">
            <label for="areas">Área</label>
            <ui-select ng-model="selectedArea.selected"
               class="btn-group bootstrap-select form-control"
               ng-disabled="false"
               append-to-body="true"
               search-enabled="false">
              <ui-select-match placeholder="Seleccionar">
                <span> @{{$select.selected.name}}</span>
              </ui-select-match>
              <ui-select-choices repeat="standardArea in standardSelectArea | filter: $select.search">
                <span ng-bind-html="standardArea.name"></span>
              </ui-select-choices>
            </ui-select>
        </div>
    </div>
    <button type="submit" class="btn btn-danger">Aceptar</button>
</form>