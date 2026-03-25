<div class="widgets">

  <div class="row">
      <div class="col-md-6">
      <div
          ba-panel
          ba-panel-title="Agregar Fuente de Ingreso"
          ba-panel-class="with-scroll">
        <div ng-include="'income_sources/form_new_income_source'"></div>
      </div>
      </div>
      
    
  </div>
    <div class="row">
        <div class="col-md-6">
          <div ba-panel ba-panel-title="Lista Fuentes de Ingreso" ba-panel-class="with-scroll">
            <div include-with-scope="income_sources/table_income_sources"></div>
          </div>
        </div>
    </div>

</div>
