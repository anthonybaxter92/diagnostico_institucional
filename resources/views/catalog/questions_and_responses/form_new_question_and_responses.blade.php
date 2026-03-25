<form>
    <div class="col-md-6">
      <div class="form-group">
        <label for="name">Nombre</label>
        <input type="text" class="form-control" id="name" placeholder="">
      </div>
    </div>
    
    <div class="col-md-3">
        <div class="form-group">
            <label for="areas">Área</label>
            <ui-select ng-model="selectedArea.selected"
               class="btn-group bootstrap-select form-control"
               ng-disabled="false"
               append-to-body="true"
               search-enabled="false"
                       on-select="getSubareas($item, $model)">
              <ui-select-match placeholder="Seleccionar">
                <span> @{{$select.selected.name}}</span>
              </ui-select-match>
              <ui-select-choices repeat="standardArea in standardSelectArea | filter: $select.search">
                <span ng-bind-html="standardArea.name"></span>
              </ui-select-choices>
            </ui-select>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="form-group">
            <label for="areas">Subárea</label>
            <ui-select ng-model="selectedSubarea.selected"
               class="btn-group bootstrap-select form-control"
               ng-disabled="false"
               append-to-body="true"
               search-enabled="false">
              <ui-select-match placeholder="Seleccionar">
                <span> @{{$select.selected.name}}</span>
              </ui-select-match>
              <ui-select-choices repeat="standardSubarea in standardSelectSubarea | filter: $select.search">
                <span ng-bind-html="standardSubarea.name"></span>
              </ui-select-choices>
            </ui-select>
        </div>
    </div>
    
    <div class="col-md-3">
      <div class="form-group">
        <label for="name">Primer Respuesta</label>
        <input type="text" class="form-control" id="name" placeholder="">
      </div>
    </div>
    
    <div class="col-md-3">
      <div class="form-group">
        <label for="name">Segunda Respuesta</label>
        <input type="text" class="form-control" id="name" placeholder="">
      </div>
    </div>
    
    <div class="col-md-3">
      <div class="form-group">
        <label for="name">Tercera Respuesta</label>
        <input type="text" class="form-control" id="name" placeholder="">
      </div>
    </div>
    
    <button type="submit" class="btn btn-danger">Aceptar</button>
</form>