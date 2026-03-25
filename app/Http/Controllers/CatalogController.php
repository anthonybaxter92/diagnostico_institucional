<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AboutUs;
use App\Models\Area;
use App\Models\City;
use App\Models\Clasification;
use App\Models\Council;
use App\Models\Country;
use App\Models\Document;
use App\Models\GeneralData;
use App\Models\IncomeSource;
use App\Models\Position;
use App\Models\PropertyType;
use App\Models\Question;
use App\Models\Response;
use App\Models\State;
use App\Models\Subarea;
use App\Models\SurveyResponse;
use App\Models\Sustaniability;
use App\Models\UserDoc;

class CatalogController extends Controller
{
    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function areas()
    {   
        return view('catalog.area.areas');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function tableAreas()
    {   
        return view('catalog.area.table_areas');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function formNewArea()
    {   
        return view('catalog.area.form_new_area');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function clasifications()
    {   
        return view('catalog.clasifications.clasifications');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function tableClasifications()
    {   
        return view('catalog.clasifications.table_clasifications');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function formNewClasification()
    {   
        return view('catalog.clasifications.form_new_clasification');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function documents()
    {   
        return view('catalog.documents.documents');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function tableDocuments()
    {   
        return view('catalog.documents.table_documents');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function formNewDocument()
    {   
        return view('catalog.documents.form_new_document');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function income_sources()
    {   
        return view('catalog.income_sources.income_sources');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function tableIncomeSources()
    {   
        return view('catalog.income_sources.table_income_sources');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function formNewIncomeSource()
    {   
        return view('catalog.income_sources.form_new_income_source');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function positions()
    {   
        return view('catalog.positions.positions');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function tablePositions()
    {   
        return view('catalog.positions.table_positions');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function formNewPosition()
    {   
        return view('catalog.positions.form_new_position');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function property_types()
    {   
        return view('catalog.property_types.property_types');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function tablePropertyTypes()
    {   
        return view('catalog.property_types.table_property_types');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function formNewPropertyType()
    {   
        return view('catalog.property_types.form_new_property_type');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function subareas()
    {   
        return view('catalog.subarea.subareas');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function tableSubareas()
    {   
        return view('catalog.subarea.table_subareas');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function formNewSubarea()
    {   
        return view('catalog.subarea.form_new_subarea');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function questionsAndResponses()
    {   
        return view('catalog.questions_and_responses.questions_and_responses');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function tableQuestionsAndResponses()
    {   
        return view('catalog.questions_and_responses.table_questions_and_responses');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function formNewQuestionAndResponses()
    {   
        return view('catalog.questions_and_responses.form_new_question_and_responses');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function get_clasifications_list()
    {
        $clasifications = array();

        $clasificationModel = Clasification::all();

        foreach($clasificationModel as $cl){
            array_push($clasifications,[
                "id" => $cl->id,
                "name" => $cl->name
            ]);
        }
        return json_encode($clasifications);
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function get_property_type_list()
    {
        $property_types = array();

        $propertyTypesModel = PropertyType::all();

        foreach($propertyTypesModel as $pt){
            array_push($property_types,[
                "id" => $pt->id,
                "name" => $pt->name
            ]);
        }
        return json_encode($property_types);
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function get_cities_list()
    {
        $cities = array();

        $cityModel = City::all();

        foreach($cityModel as $ct){
            array_push($cities,[
                "id" => $ct->id,
                "name" => $ct->name
            ]);
        }
        return json_encode($cities);
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function get_list_areas()
    {
        $areas = array();

        $areaModel = Area::where(['status' => '1'])->get();

        foreach($areaModel as $ar){
            array_push($areas,[
                "id" => $ar->id,
                "name" => $ar->name
            ]);
        }

        return json_encode($areas);
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function get_list_documents()
    {
        $documents = array();

        $documentModel = Document::where(['status' => '1'])->get();

        foreach($documentModel as $dts){
            array_push($documents,[
                "id" => $dts->id,
                "name" => $dts->name
            ]);
        }

        return json_encode($documents);
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function get_list_income_sources()
    {
        $income_sources = array();

        $income_sourceModel = IncomeSource::where(['status' => '1'])->get();

        foreach($income_sourceModel as $dts){
            array_push($income_sources,[
                "id" => $dts->id,
                "name" => $dts->name
            ]);
        }

        return json_encode($income_sources);
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function get_list_positions()
    {
        $positions = array();

        $positionModel = Position::where(['status' => '1'])->get();

        foreach($positionModel as $pns){
            array_push($positions,[
                "id" => $pns->id,
                "name" => $pns->name
            ]);
        }

        return json_encode($positions);
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function get_list_subareas()
    {
        $subareas = array();

        $areaModel = Subarea::where(['status' => '1'])->get();

        foreach($areaModel as $sa){
            array_push($subareas,[
                "id" => $sa->id,
                "name" => $sa->name,
                "area" => $sa->getAreaAssociated()->first()->name
            ]);
        }

        return json_encode($subareas);
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function get_subareas($id_area)
    {
        $subareas = array();

        $areaModel = Subarea::where(['id_area' => $id_area])
                        ->where(['status' => '1'])->get();

        foreach($areaModel as $sa){
            array_push($subareas,[
                "id" => $sa->id,
                "name" => $sa->name
            ]);
        }

        return json_encode($subareas);
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function get_questions_and_responses()
    {
        $questions_and_responses = array();

        $questions_and_responsesModel = Question::where(['status' => '1'])->get();

        foreach($questions_and_responsesModel as $qr){
            array_push($questions_and_responses,[
                "id" => $qr->id,
                "name" => $qr->name,
                "area" => $qr->getAreaAssociated()->first()->name,
                "subarea" => $qr->getSubareaAssociated()->first()->name
            ]);
        }

        return json_encode($questions_and_responses);
    }
}
