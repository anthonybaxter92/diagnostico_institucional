<div class="widgets">

  <div class="row">
      <div class="col-md-6">
      <div
          ba-panel
          ba-panel-title="Agregar Tipo de Propiedad"
          ba-panel-class="with-scroll">
        <div ng-include="'property_type/form_new_property_type'"></div>
      </div>
      </div>
      
    
  </div>
    <div class="row">
        <div class="col-md-6">
          <div ba-panel ba-panel-title="Lista Tipo de Propiedad" ba-panel-class="with-scroll">
            <div include-with-scope="property_type/table_property_types"></div>
          </div>
        </div>
    </div>

</div>
