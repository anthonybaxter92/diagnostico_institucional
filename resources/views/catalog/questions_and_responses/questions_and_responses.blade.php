<div class="widgets">

  <div class="row">
      <div class="col-md-12">
      <div
          ba-panel
          ba-panel-title="Agregar Pregunta"
          ba-panel-class="with-scroll">
        <div ng-include="'questions_and_responses/form_new_question_and_responses'"></div>
      </div>
      </div>
      
    <div class="col-md-12">
      <div ba-panel ba-panel-title="Lista Preguntas y Respuestas" ba-panel-class="with-scroll">
        <div include-with-scope="questions_and_responses/table_questions_and_responses"></div>
      </div>
    </div>
  </div>

</div>
