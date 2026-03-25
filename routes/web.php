<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

/*Route::get('/', function () {
    return view('welcome');
});*/

Auth::routes();

//Route::get('/home', 'HomeController@index')->name('home');


Route::group(['middleware' => 'auth'], function(){

    Route::get('/', 'MainController@index');

    Route::group(['prefix' => 'template'], function () {
        
        Route::get('/back_top', 'View\TemplateController@backTop');
        Route::get('/ba_sidebar', 'View\TemplateController@baSidebar');
        Route::get('/ba_wizard', 'View\TemplateController@baWizard');
        Route::get('/ba_wizard_step', 'View\TemplateController@baWizardStep');
        Route::get('/content_top', 'View\TemplateController@contentTop');
        Route::get('/msg_center', 'View\TemplateController@msgCenter');
        Route::get('/page_top', 'View\TemplateController@pageTop');
        Route::get('/progress_bar_round', 'View\TemplateController@progressBarRound');
        Route::get('/widgets', 'View\TemplateController@widgets');
        Route::get('/baSwitcher', 'View\TemplateController@baSwitcher');
        
        // General Modals
        Route::get('/success_modal/{msg}', 'View\TemplateController@main_successModal');
        Route::get('/info_modal/{msg}', 'View\TemplateController@main_infoModal');
        Route::get('/warning_modal/{msg}', 'View\TemplateController@main_warningModal');
        Route::get('/danger_modal/{msg}', 'View\TemplateController@main_dangerModal');
        
    });

    Route::group(['prefix' => 'main'], function () {

        Route::get('/wellcome', 'MainController@mainView');

    });

    Route::group(['prefix' => 'areas'], function () {
        
        # Views
        Route::get('/areas', 'CatalogController@areas');
        Route::get('/table_areas', 'CatalogController@tableAreas');
        Route::get('/form_new_area', 'CatalogController@formNewArea');

        # Resources
        Route::get('/list_table_areas', 'CatalogController@get_list_areas');

    });

    Route::group(['prefix' => 'users'], function () {

        
        # Views
        Route::get('/users', 'UserController@users');
        Route::get('/table_users', 'UserController@tableUsers');

        # Resources
        Route::get('/list_table_users', 'UserController@get_list_users');

    });

    Route::group(['prefix' => 'company'], function () {

        # Views
        Route::get('/information', 'MainController@instructions');
        Route::get('/start_process', 'CompanyController@startProcessWizard');

    });

    Route::group(['prefix' => 'clasification'], function () {

        # Views
        Route::get('/clasifications', 'CatalogController@clasifications');
        Route::get('/table_clasifications', 'CatalogController@tableClasifications');
        Route::get('/form_new_clasification', 'CatalogController@formNewClasification');

        # Resources
        Route::get('/get_clasifications_list', 'CatalogController@get_clasifications_list');

    });

    Route::group(['prefix' => 'documents'], function () {
        
        # Views
        Route::get('/documents', 'CatalogController@documents');
        Route::get('/table_documents', 'CatalogController@tableDocuments');
        Route::get('/form_new_document', 'CatalogController@formNewDocument');

        # Resources
        Route::get('/list_table_documents', 'CatalogController@get_list_documents');

    });

    Route::group(['prefix' => 'income_sources'], function () {
        
        # Views
        Route::get('/income_sources', 'CatalogController@income_sources');
        Route::get('/table_income_sources', 'CatalogController@tableIncomeSources');
        Route::get('/form_new_income_source', 'CatalogController@formNewIncomeSource');

        # Resources
        Route::get('/list_table_income_sources', 'CatalogController@get_list_income_sources');

    });

    Route::group(['prefix' => 'positions'], function () {
        
        # Views
        Route::get('/positions', 'CatalogController@positions');
        Route::get('/table_positions', 'CatalogController@tablePositions');
        Route::get('/form_new_position', 'CatalogController@formNewPosition');

        # Resources
        Route::get('/list_table_positions', 'CatalogController@get_list_positions');

    });

    Route::group(['prefix' => 'property_type'], function () {

        # Views
        Route::get('/property_types', 'CatalogController@property_types');
        Route::get('/table_property_types', 'CatalogController@tablePropertyTypes');
        Route::get('/form_new_property_type', 'CatalogController@formNewPropertyType');

        # Resources
        Route::get('/get_property_type_list', 'CatalogController@get_property_type_list');

    });

    Route::group(['prefix' => 'subareas'], function () {
        
        # Views
        Route::get('/subareas', 'CatalogController@subareas');
        Route::get('/table_subareas', 'CatalogController@tableSubareas');
        Route::get('/form_new_subarea', 'CatalogController@formNewSubarea');

        # Resources
        Route::get('/list_table_subareas', 'CatalogController@get_list_subareas');

        Route::get('/get_subareas/{id_area}', 'CatalogController@get_subareas');

    });

    Route::group(['prefix' => 'questions_and_responses'], function () {
        
        # Views
        Route::get('/questions_and_responses', 'CatalogController@questionsAndResponses');
        Route::get('/table_questions_and_responses', 'CatalogController@tableQuestionsAndResponses');
        Route::get('/form_new_question_and_responses', 'CatalogController@formNewQuestionAndResponses');

        # Resources
        Route::get('/get_questions_and_responses', 'CatalogController@get_questions_and_responses');

    });

    Route::group(['prefix' => 'city'], function () {

        # Resources
        Route::get('/get_cities_list', 'CatalogController@get_cities_list');

    });

    Route::group(['prefix' => 'quiz'], function () {

        # Views
        Route::get('/get_quiz', 'EvaluationController@get_quiz');
        Route::get('/quiz_users', 'EvaluationController@quiz_users');
        Route::get('/table_quiz_users', 'EvaluationController@table_quiz_users');
        Route::get('/quiz', 'EvaluationController@quiz');
        Route::get('/quiz_results', 'EvaluationController@quiz_results');

        # Resources
        Route::post('/store_responses_quiz', 'EvaluationController@storeResponses');
        Route::get('/list_table_quiz_users', 'EvaluationController@getListQuizUsers');
        Route::get('/get_general_data/{id_user}', 'EvaluationController@getGeneralData');
        Route::get('/get_result_evaluation/{id_user}', 'EvaluationController@getGeneralInfo');
        Route::get('/get_result_quiz/{id_user}', 'EvaluationController@getResultQuiz');

    });

});