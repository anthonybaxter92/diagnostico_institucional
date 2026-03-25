<?php

namespace App\Http\Controllers\View;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TemplateController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //return view('main.main');
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function backTop()
    {
        return view('template.components.backTop');
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function baSidebar()
    {
        return view('template.components.ba-sidebar');
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function baWizard()
    {
        return view('template.components.baWizard');
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function baWizardStep()
    {
        return view('template.components.baWizardStep');
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function contentTop()
    {
        return view('template.components.contentTop');
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function msgCenter()
    {
        return view('template.components.msgCenter');
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function pageTop()
    {
        return view('template.components.pageTop');
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function progressBarRound()
    {
        return view('template.components.progressBarRound');
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function widgets()
    {
        return view('template.components.widgets');
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function baSwitcher()
    {
        return view('template.components.baSwitcher');
    }

    /**
     * Modal View Success
     *
     * @return \Illuminate\Http\Response
     */
    public function main_successModal($msg)
    {
        return view('template.modals.successModal', ["msg" => $msg]);
    }

    /**
     * Modal View Info
     *
     * @return \Illuminate\Http\Response
     */
    public function main_infoModal($msg)
    {
        return view('template.modals.infoModal', ["msg" => $msg]);
    }

    /**
     * Modal View Warning
     *
     * @return \Illuminate\Http\Response
     */
    public function main_warningModal($msg)
    {
        return view('template.modals.warningModal', ["msg" => $msg]);
    }

    /**
     * Modal View Danger
     *
     * @return \Illuminate\Http\Response
     */
    public function main_dangerModal($msg)
    {
        return view('template.modals.dangerModal', ["msg" => $msg]);
    }
}
