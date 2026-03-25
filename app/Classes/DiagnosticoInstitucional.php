<?php
/**
 * Created by ElMarine7.
 * User: antoniobaez
 * Date: 02/12/19
 * Time: 7:57 PM
 */

namespace App\Classes;

use Session;
use Hash;
use Html;
use File;
use Exception;
use Auth;
use DB;
use Mail;
use URL;

class DiagnosticoInstitucional
{
    /**
     * Get site information
     *
     * @return String
     */
    public static function getSiteInformation()
    {
        return 'Apoyo Resiliencia 2021 - Diagnostico Institucional';
    }
}