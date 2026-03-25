<div class="widgets">

  <div class="row">
      <div class="col-md-3">
      <div
          ba-panel
          ba-panel-title="Agregar Area"
          ba-panel-class="with-scroll">
        <div ng-include="'areas/form_new_area'"></div>
      </div>
      </div>
      
    
  </div>
    <div class="row">
        <div class="col-md-6">
      <div ba-panel ba-panel-title="Lista Areas" ba-panel-class="with-scroll">
        <div include-with-scope="areas/table_areas"></div>
      </div>
    </div>
    </div>

</div>
