<div class="widgets">

  <div class="row">
      <div class="col-md-6">
      <div
          ba-panel
          ba-panel-title="Agregar Clasificación"
          ba-panel-class="with-scroll">
        <div ng-include="'clasification/form_new_clasification'"></div>
      </div>
      </div>
      
  </div>
    <div class="row">
        <div class="col-md-6">
          <div ba-panel ba-panel-title="Lista Clasificaciones" ba-panel-class="with-scroll">
            <div include-with-scope="clasification/table_clasifications"></div>
          </div>
        </div>
    </div>
    
</div>
