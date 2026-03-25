<div class="widgets">

  <div class="row">
      <div class="col-md-12">
      <div
          ba-panel
          ba-panel-title="Agregar Subárea"
          ba-panel-class="with-scroll">
        <div ng-include="'subareas/form_new_subarea'"></div>
      </div>
      </div>
      
    <div class="col-md-12">
      <div ba-panel ba-panel-title="Lista Subáreas" ba-panel-class="with-scroll">
        <div include-with-scope="subareas/table_subareas"></div>
      </div>
    </div>
  </div>

</div>
