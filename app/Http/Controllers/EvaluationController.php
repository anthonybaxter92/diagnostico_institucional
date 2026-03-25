<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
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
use App\Models\Propertytype;
use App\Models\Question;
use App\Models\Response;
use App\Models\State;
use App\Models\Subarea;
use App\Models\SurveyResponse;
use App\Models\Sustaniability;
use App\Models\UserDoc;
use Auth;
use DB;

class EvaluationController extends Controller
{   
    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function quiz_users()
    {   
        return view('diagnosis.quiz_users');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function table_quiz_users()
    {   
        return view('diagnosis.table_quiz_users');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function quiz()
    {   
        return view('diagnosis.quiz');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function quiz_results()
    {   
        return view('diagnosis.quiz_results');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function getListQuizUsers()
    {
        $users = array();

        $userModel = User::where(['role' => 0])->get();

        foreach($userModel as $ur){
            array_push($users,[
                "id" => $ur->id,
                "name" => $ur->name,
                "institution" => $ur->institution,
                "status_quiz" => count($ur->getSurveyResponses()->get()) > 0 ? 1 : 0
            ]);
        }
        return json_encode($users);
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function get_quiz()
    {
        $quiz = array();

        $areaModel = Area::all();

        foreach($areaModel as $am){
            
            $subareas = array();
            $subareaModel = $am->getSubareas()->get();
            
            foreach($subareaModel as $sm){

                $questions = array();
                $questionModel = $sm->getQuestions()->get();

                foreach($questionModel as $qm){

                    if($qm->status == 1){
                        array_push($questions,[
                            "id" => $qm->id,
                            "name" => $qm->name,
                            "responses" => $qm->getResponses()->get()
                        ]);
                    }
                }

                array_push($subareas,[
                    "id" => $sm->id,
                    "name" => $sm->name,
                    "questions" => $questions
                ]);
            }

            array_push($quiz,[
                "id" => $am->id,
                "name" => $am->name,
                "subareas" => $subareas
            ]);


        }

        return json_encode($quiz);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function storeResponses(Request $request)
    {
        $responses = json_decode($request->input('quiz_responses'));
        $weighings = json_decode($request->input('quiz_weighings'));
        $comments = json_decode($request->input('quiz_comments'));

        //var_dump($responses);
        //var_dump($weighings);

        DB::beginTransaction();

        try{

            GeneralData::create([
                'name' => $request->input('gi_nombre'), 
                'business_name' => $request->input('gi_razonsocial'), 
                'rfc' => $request->input('gi_rfc'), 
                'recent_project' => 1, 
                'constitution_date' => $request->input('gi_fechaconstitucion'), 
                'operation_start' => $request->input('gi_fechaoperacion'), 
                'comments' => $request->input('gi_comentarios'), 
                'street' => $request->input('gi_calle'), 
                'number' => $request->input('gi_numero'), 
                'suburb' => $request->input('gi_colonia'), 
                'postal_code' => $request->input('gi_codigopostal'),
                'office_phone' => $request->input('gi_telefonooficina'), 
                'website' => $request->input('gi_sitioweb'), 
                'email' => $request->input('gi_email'), 
                'contact_name' => $request->input('gi_nombrecontacto'), 
                'contact_phone' => $request->input('gi_telefonocontacto'), 
                'contact_email' => $request->input('gi_emailcontacto'), 
                'id_user' => Auth::user()->id, 
                'id_clasification' => $request->input('gi_clasificacion'), 
                'id_property_type' => $request->input('gi_tipopropiedad'), 
                'id_city' => $request->input('gi_ciudad'), 
                'id_state' => 1, 
                'id_country' => 1
            ]);

            AboutUs::create([ 
                'mission' => $request->input('au_mision'), 
                'vision' => $request->input('au_vision'), 
                'values' => $request->input('au_valores'), 
                'brief_history' => $request->input('au_brevehistoria'), 
                'organization_awards' => $request->input('au_premiosreconocimientos'), 
                'id_user' => Auth::user()->id
            ]);

            for($i = 1; $i < count($responses); $i++){
                SurveyResponse::create([
                    'weighing' => $weighings[$i], 
                    'comment' => $comments[$i], 
                    'id_response' => $responses[$i], 
                    'id_user' => Auth::user()->id
                ]);    
            }
        
        }catch(\Exception $e){
            DB::rollBack();
            echo $e;
            exit;
        }

        DB::commit();

        return json_encode(["success"]);
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function getGeneralInfo($id_user)
    {
        $general_data = GeneralData::where(['id_user' => $id_user])->first();
        $about_us = AboutUs::where(['id_user' => $id_user])->first();

        $general_info = [
            "nombre" => $general_data->name,
            "razon_social" => $general_data->business_name,
            "rfc" => $general_data->rfc,
            "proyecto_reciente" => $general_data->recent_project,
            "fecha_constitucion" => $general_data->constitution_date,
            "inicio_operacion" => $general_data->operation_start,
            "comentarios" => $general_data->comments,
            "calle" => $general_data->street,
            "numero" => $general_data->number,
            "colonia" => $general_data->suburb,
            "codigo_postal" => $general_data->postal_code,
            "telefono_oficina" => $general_data->office_phone,
            "sitio_web" => $general_data->website,
            "correo_electronico" => $general_data->email,
            "nombre_contacto" => $general_data->contact_name,
            "telefono_contacto" => $general_data->contact_phone,
            "email_contacto" => $general_data->contact_email,
            "clasificacion" => $general_data->getClasificationAssociated()->first()->name,
            "tipo_propiedad" => $general_data->getPropertyTypeAssociated()->first()->name,
            "ciudad" => $general_data->getCityAssociated()->first()->name,
            "estado" => $general_data->getStateAssociated()->first()->name,
            "pais" => $general_data->getCountryAssociated()->first()->name,
            "mision" => $about_us->mission,
            "vision" => $about_us->vision,
            "valores" => $about_us->values,
            "breve_historia" => $about_us->brief_history,
            "premios" => $about_us->organization_awards
        ];

        return json_encode($general_info);
    } 

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function getResultQuiz($id_user)
    {
        $result_quiz = array();
        $areaModel = Area::all();
        $user = User::find($id_user);

        $promedioTotal = 0;
        $sumatoria = 0;
        $cantidad = 0;

        foreach($areaModel as $am){

            $subareas = array();
            $subareaModel = $am->getSubareas()->get();
            $promedio_area = 0;
            $cant_pa = 0;

            foreach($subareaModel as $sm){

                $user_responses = $user->getSurveyResponses()->get();
                $promedio_subarea = 0;
                $cant_psa = 0;

                foreach($user_responses as $ur){
                    
                    if($ur->getResponseAssociated()->first()->getQuestionAssociated()->first()->id_subarea == $sm->id){
                        $promedio_subarea += $ur->weighing;
                        $cant_psa++;
                    }
                }
                
                $subpromedio = number_format($promedio_subarea / ($cant_psa == 0 ? 1 : $cant_psa), 2, '.', '');

                array_push($subareas,[
                    "id" => $sm->id,
                    "name" => $sm->name,
                    "promedio_subarea" => $subpromedio
                ]);

                $promedio_area += $subpromedio;
                $cant_pa++;
            }

            $promedio = number_format($promedio_area / ($cant_pa == 0 ? 1 : $cant_pa), 2, '.', '');
            $cantidad++;
            $sumatoria += $promedio;
            array_push($result_quiz,[
                "id" => $am->id,
                "name" => $am->name,
                "promedio_area" => $promedio,
                "subareas" => $subareas
            ]);
        }

        $promedioTotal = number_format($sumatoria / $cantidad, 2, '.', '');

        //return json_encode(array($promedioTotal,$result_quiz));
        return json_encode($result_quiz);
        //return json_encode(["A" =>$result_quiz]);
    }
}
