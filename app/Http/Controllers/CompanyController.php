<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use URL;
use DiagnosticoInstitucional;

class CompanyController extends Controller
{
    /**
     *
     *
     * @return \Illuminate\Http\Response
     */
    public function startProcessWizard()
    {
        return view('company.wizard');
    }
}
