<div class="widgets">

  <div class="row">
      <div class="col-md-6">
      <div
          ba-panel
          ba-panel-title="Agregar Documento"
          ba-panel-class="with-scroll">
        <div ng-include="'documents/form_new_document'"></div>
      </div>
      </div>
      
    <div class="col-md-12">
      <div ba-panel ba-panel-title="Lista Documentos" ba-panel-class="with-scroll">
        <div include-with-scope="documents/table_documents"></div>
      </div>
    </div>
  </div>

</div>
