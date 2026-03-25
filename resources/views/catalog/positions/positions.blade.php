<div class="widgets">

  <div class="row">
      <div class="col-md-6">
      <div
          ba-panel
          ba-panel-title="Agregar Puesto"
          ba-panel-class="with-scroll">
        <div ng-include="'positions/form_new_position'"></div>
      </div>
      </div>
      
    
  </div>
    <div class="row">
        <div class="col-md-6">
          <div ba-panel ba-panel-title="Lista Puestos en el Consejo" ba-panel-class="with-scroll">
            <div include-with-scope="positions/table_positions"></div>
          </div>
        </div>
    </div>

</div>
