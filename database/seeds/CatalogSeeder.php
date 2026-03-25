<?php

use Illuminate\Database\Seeder;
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

class CatalogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Areas

        $area1 = Area::create([
            'name' => "I. Gobierno y Estrategia",
        ]);

        $area2 = Area::create([
            'name' => "II. Generación de Ingresos",
        ]);

        $area3 = Area::create([
            'name' => "III. Comunicación",
        ]);

        $area4 = Area::create([
            'name' => "IV. Administración",
        ]);

        $area5 = Area::create([
            'name' => "V. Operación",
        ]);

        // Subarea

        $subarea1 = Subarea::create([
            'name' => "A. Planeación Estratégica",
            'id_area' => $area1->id
        ]);

        $subarea2 = Subarea::create([
            'name' => "B. Gobernanza y Entorno",
            'id_area' => $area1->id
        ]);

        $subarea3 = Subarea::create([
            'name' => "C. Órgano de Gobierno",
            'id_area' => $area1->id
        ]);

        $subarea4 = Subarea::create([
            'name' => "D. Estructura Organizacional y Liderazgo de la Dirección",
            'id_area' => $area1->id
        ]);

        $subarea5 = Subarea::create([
            'name' => "A. Estrategia  Para la Generación de Ingresos",
            'id_area' => $area2->id
        ]);

        $subarea6 = Subarea::create([
            'name' => "B. Sustentabilidad y Procuración de Fondos",
            'id_area' => $area2->id
        ]);

        $subarea7 = Subarea::create([
            'name' => "C. Patrimonio",
            'id_area' => $area2->id
        ]);

        $subarea8 = Subarea::create([
            'name' => "A. Comunicación Organizacional",
            'id_area' => $area3->id
        ]);

        $subarea9 = Subarea::create([
            'name' => "B. Transparencia",
            'id_area' => $area3->id
        ]);

        $subarea10 = Subarea::create([
            'name' => "C. Mercadotecnia Social",
            'id_area' => $area3->id
        ]);

        $subarea11 = Subarea::create([
            'name' => "A. Administración Financiera",
            'id_area' => $area4->id
        ]);

        $subarea12 = Subarea::create([
            'name' => "B. Capital Humano",
            'id_area' => $area4->id
        ]);

        $subarea13 = Subarea::create([
            'name' => "C. Recursos Materiales",
            'id_area' => $area4->id
        ]);

        $subarea14 = Subarea::create([
            'name' => "D. Asuntos Legales",
            'id_area' => $area4->id
        ]);

        $subarea15 = Subarea::create([
            'name' => "A. Diseño de Programas Institucionales",
            'id_area' => $area5->id
        ]);

        $subarea16 = Subarea::create([
            'name' => "B. Operación de Programas",
            'id_area' => $area5->id
        ]);

        $subarea17 = Subarea::create([
            'name' => "C. Evaluación y Revisión de Modelo de Atención",
            'id_area' => $area5->id
        ]);

        // Country

        $country1 = Country::create([
           'name' => "México",
        ]); 

        // State

        $state1 = State::create([
            'name' => "Nuevo León",
            'id_country' => $country1->id
        ]); 

        // City

        $city1 = City::create([
            'name' => "Abasolo",
            'id_state' => $state1->id
        ]);

        $city2 = City::create([
            'name' => "Agualeguas",
            'id_state' => $state1->id
        ]);

        $city3 = City::create([
            'name' => "Allende",
            'id_state' => $state1->id
        ]);

        $city4 = City::create([
            'name' => "Anahuac",
            'id_state' => $state1->id
        ]);

        $city5 = City::create([
            'name' => "Apodaca",
            'id_state' => $state1->id
        ]);

        $city5 = City::create([
            'name' => "Arramberri",
            'id_state' => $state1->id
        ]);
        
        $city6 = City::create([
            'name' => "Bustamante",
            'id_state' => $state1->id
        ]);

        $city7 = City::create([
            'name' => "Cadereyta Jimenez",
            'id_state' => $state1->id
        ]);

        $city8 = City::create([
            'name' => "Cerralvo",
            'id_state' => $state1->id
        ]);

        $city9 = City::create([
            'name' => "China",
            'id_state' => $state1->id
        ]);

        $city10 = City::create([
            'name' => "Cienega de Flores",
            'id_state' => $state1->id
        ]);

        $city11 = City::create([
            'name' => "Doctor Arroyo",
            'id_state' => $state1->id
        ]);

        $city12 = City::create([
            'name' => "Doctor Coss",
            'id_state' => $state1->id
        ]);

        $city13 = City::create([
            'name' => "Doctor Gonzales",
            'id_state' => $state1->id
        ]);

        $city14 = City::create([
            'name' => "El Carmen",
            'id_state' => $state1->id
        ]);

        $city15 = City::create([
            'name' => "Galeana",
            'id_state' => $state1->id
        ]);

        $city16 = City::create([
            'name' => "Garcia",
            'id_state' => $state1->id
        ]);

        $city17 = City::create([
            'name' => "General Bravo",
            'id_state' => $state1->id
        ]);

        $city18 = City::create([
            'name' => "General Escobedo",
            'id_state' => $state1->id
        ]);

        $city18 = City::create([
            'name' => "General Teran",
            'id_state' => $state1->id
        ]);

        $city19 = City::create([
            'name' => "General Trevino",
            'id_state' => $state1->id
        ]);

        $city20 = City::create([
            'name' => "General Zaragoza",
            'id_state' => $state1->id
        ]);

        $city21 = City::create([
            'name' => "General Zuazua",
            'id_state' => $state1->id
        ]);

        $city22 = City::create([
            'name' => "Guadalupe",
            'id_state' => $state1->id
        ]);

        $city23 = City::create([
            'name' => "Hidalgo",
            'id_state' => $state1->id
        ]);

        $city24 = City::create([
            'name' => "Higueras",
            'id_state' => $state1->id
        ]);

        $city25 = City::create([
            'name' => "Hualahuises",
            'id_state' => $state1->id
        ]);

        $city26 = City::create([
            'name' => "Iturbide",
            'id_state' => $state1->id
        ]);

        $city27 = City::create([
            'name' => "Juarez",
            'id_state' => $state1->id
        ]);

        $city28 = City::create([
            'name' => "Lampazos de Naranjo",
            'id_state' => $state1->id
        ]);

        $city29 = City::create([
            'name' => "Linares",
            'id_state' => $state1->id
        ]);

        $city30 = City::create([
            'name' => "Los Aldamas",
            'id_state' => $state1->id
        ]);

        $city31 = City::create([
            'name' => "Los Herreras",
            'id_state' => $state1->id
        ]);

        $city32 = City::create([
            'name' => "Los Ramones",
            'id_state' => $state1->id
        ]);

        $city33 = City::create([
            'name' => "Marin",
            'id_state' => $state1->id
        ]);

        $city34 = City::create([
            'name' => "Melchor Ocampo",
            'id_state' => $state1->id
        ]);

        $city35 = City::create([
            'name' => "Mier y Noriega",
            'id_state' => $state1->id
        ]);

        $city36 = City::create([
            'name' => "Mina",
            'id_state' => $state1->id
        ]);

        $city37 = City::create([
            'name' => "Montemorelos",
            'id_state' => $state1->id
        ]);

        $city38 = City::create([
            'name' => "Monterrey",
            'id_state' => $state1->id
        ]);

        $city39 = City::create([
            'name' => "Paras",
            'id_state' => $state1->id
        ]);

        $city40 = City::create([
            'name' => "Pesqueria",
            'id_state' => $state1->id
        ]);

        $city41 = City::create([
            'name' => "Rayones",
            'id_state' => $state1->id
        ]);

        $city42 = City::create([
            'name' => "Salinas Hidalgo",
            'id_state' => $state1->id
        ]);

        $city43 = City::create([
            'name' => "Salinas Victoria",
            'id_state' => $state1->id
        ]);
        
        $city44 = City::create([
            'name' => "San Nicolas de los Garza",
            'id_state' => $state1->id
        ]);

        $city45 = City::create([
            'name' => "San Pedro Garza Garcia",
            'id_state' => $state1->id
        ]);

        $city46 = City::create([
            'name' => "Santa Catarina",
            'id_state' => $state1->id
        ]);

        $city47 = City::create([
            'name' => "Santiago",
            'id_state' => $state1->id
        ]);

        $city48 = City::create([
            'name' => "Vallecillo",
            'id_state' => $state1->id
        ]);

        // Clasificación

        $clasifitacion1 = Clasification::create([
            'name' => "Asistencial",
        ]);
        
        $clasifitacion2 = Clasification::create([
            'name' => "Educativa",
        ]);

        $clasifitacion3 = Clasification::create([
            'name' => "Moral",
        ]);

        // Document

        $document1 = Document::create([
            'name' => "C 4.Materiales de difusión (trípticos, dípticos, postales, carteles, entre otros)",
        ]);

        $document2 = Document::create([
            'name' => "GyE. 1. Planeación estratégica año anterior y/o siguiente año",
        ]);

        $document3 = Document::create([
            'name' => "GyE 3. Diagnóstico institucional (FODA)",
        ]);

        $document4 = Document::create([
            'name' => "GyE 4. Manuales de Procedimientos de todas las areas",
        ]);

        $document5 = Document::create([
            'name' => "GyE. 2.Diagnóstico del escenario donde trabaja la institución, problemática y población que atiende. (sustento teórico y justificación)",
        ]);

        $document6 = Document::create([
            'name' => "A 19. Comprobantes del cumplimiento con las obligaciones legales de carácter administrativo (Ejemplo: Protección civil, NOMS, Sanidad, Propiedad intelectual)",
        ]);

        $document7 = Document::create([
            'name' => "GyE 6. Lista y currículum de miembros del Órgano de Gobierno (consejo o patronato)",
        ]);

        $document8 = Document::create([
            'name' => "GyE 7. Organigrama del órgano de gobierno y comités en caso de existir. (consejo o patronato)",
        ]);

        $document9 = Document::create([
            'name' => "GyE 8. Currículum del Director General de la organización.",
        ]);

        $document10 = Document::create([
            'name' => "GyE 9.Currículum de los empleados de primer nivel.",
        ]);

        $document11 = Document::create([
            'name' => "PF 1. Plan o programa de generación de ingresos (objetivos, metas, fechas y estrategias)",
        ]);

        $document12 = Document::create([
            'name' => "PF 2. Relación de donantes ",
        ]);

        $document13 = Document::create([
            'name' => "GyE 5. Minutas, memorándums, acuerdos de reuniones de Consejo",
        ]);

        $document14 = Document::create([
            'name' => "PF 3.Relación de eventos realizados para la generación de ingresos (subasta, cena, venta de artículos, carrera deportiva, entre otros)",
        ]);

        $document15 = Document::create([
            'name' => "PF 4 Plan de captación y seguimiento de donantes.",
        ]);

        $document16 = Document::create([
            'name' => "PF 5. Relación de donativos en especie",
        ]);

        $document17 = Document::create([
            'name' => "C 1. Plan o Estrategias de comunicación en redes sociales u otro medio.",
        ]);

        $document18 = Document::create([
            'name' => "C 2. Estrategia y/o herramientas de comunicación y retroalimentación entre beneficiarios e institución.",
        ]);

        $document19 = Document::create([
            'name' => "C 3.Registro de marca.",
        ]);

        $document20 = Document::create([
            'name' => "C 5. Informes de las actividades de la organización/ Informe anual",
        ]);

        $document21 = Document::create([
            'name' => "A 1.Presupuesto año anterior y próximo año",
        ]);

        $document22 = Document::create([
            'name' => "A 2. Datos del contador y auditores",
        ]);

        $document23 = Document::create([
            'name' => "A 3.Ultimos Estados financieros dictaminados",
        ]);

        $document24 = Document::create([
            'name' => "A 4.  Ultima Balanza de comprobación de ingresos y egresos",
        ]);

        $document25 = Document::create([
            'name' => "A 5. Última declaración de impuestos",
        ]);

        $document26 = Document::create([
            'name' => "A 6.Organigrama ",
        ]);

        $document27 = Document::create([
            'name' => "A 7. Relación de empleados, sueldo y tipo de régimen bajo el cual está contratado",
        ]);

        $document28 = Document::create([
            'name' => "A 8. Reglamento interno (personal)",
        ]);

        $document29 = Document::create([
            'name' => "A 9. Manual de descripción de puestos o equivalentes",
        ]);

        $document30 = Document::create([
            'name' => "A 10.Evaluaciones de desempeño realizadas al personal.",
        ]);

        $document31 = Document::create([
            'name' => "A 11. Comprobación de número de voluntarios y programa en el que trabajan",
        ]);

        $document32 = Document::create([
            'name' => "A 12.Manual de Voluntariado.",
        ]);

        $document33 = Document::create([
            'name' => "A 13. Inventario de los recursos materiales",
        ]);

        $document34 = Document::create([
            'name' => "A 14. Acta constitutiva / Estatutos / Poderes notariales",
        ]);

        $document35 = Document::create([
            'name' => "A 15. Aviso de continuidad de actividades SAT.",
        ]);

        $document36 = Document::create([
            'name' => "A 16. Oficio de autorización SAT donataria autorizada",
        ]);

        $document37 = Document::create([
            'name' => "A 17. Oficio de autorización SAT para evitar doble tributación (generación de ingresos internacionales)",
        ]);

        $document38 = Document::create([
            'name' => "A 18. CLUNI (Clave Única de Inscripción en el Registro)",
        ]);

        $document39 = Document::create([
            'name' => "A 20. Datos del bufete legal externo.",
        ]);

        $document40 = Document::create([
            'name' => "OP 6. Informe de Resultados o equivalente de las evaluaciones de desempe�o y resultado de los programas y/o servicios que ofrecen",
        ]);

        $document41 = Document::create([
            'name' => "OP 5. Registros operativos (expedientes, listas de asistencia, padrones, fotografías, videos, memorias)",
        ]);

        $document42 = Document::create([
            'name' => "OP 4.Manual de políticas de operación",
        ]);

        $document43 = Document::create([
            'name' => "OP 3. Programación operativo anual",
        ]);

        $document44 = Document::create([
            'name' => "OP 2. Modelo de atención y metodología (Relación de programas específicos e institucionales operando)",
        ]);

        $document45 = Document::create([
            'name' => "OP 1. Diagnóstico de las comunidades y la problemática que se trabaja",
        ]);

        // Income Source

        $income_source1 = IncomeSource::create([
            'name' => "Aportaciones de Consejeros",
        ]);

        $income_source2 = IncomeSource::create([
            'name' => "Gobierno",
        ]);

        $income_source3 = IncomeSource::create([
            'name' => "Empresas",
        ]);

        $income_source4 = IncomeSource::create([
            'name' => "Convocatorias",
        ]);

        $income_source5 = IncomeSource::create([
            'name' => "Donantes Individuales",
        ]);

        $income_source6 = IncomeSource::create([
            'name' => "Actividades Comerciales (bazares, rifas, eventos, etc)  ",
        ]);

        $income_source7 = IncomeSource::create([
            'name' => "Otros",
        ]);

        // Position

        $position1 = Position::create([
            'name' => "Fundador",
        ]);

        $position2 = Position::create([
            'name' => "Presidente",
        ]);

        $position3 = Position::create([
            'name' => "Vicepresidente",
        ]);

        $position4 = Position::create([
            'name' => "Secretario",
        ]);

        $position5 = Position::create([
            'name' => "Tesorero",
        ]);

        $position6 = Position::create([
            'name' => "Director",
        ]);

        $position7 = Position::create([
            'name' => "Consejero",
        ]);

        $position8 = Position::create([
            'name' => "Representante Legal",
        ]);

        // Property Type

        $property_type1 = PropertyType::create([
            'name' => "Propia",
        ]);

        $property_type2 = PropertyType::create([
            'name' => "Rentada",
        ]);

        $property_type3 = PropertyType::create([
            'name' => "En comodato",
        ]);

        $property_type4 = PropertyType::create([
            'name' => "Prestada",
        ]);

        // Question

        $question1 = Question::create([
            'name' => "1.1 Misión",
            'id_area' => $area1->id,
            'id_subarea' => $subarea1->id
        ]);

        $question2 = Question::create([
            'name' => "1.2 Visión",
            'id_area' => $area1->id,
            'id_subarea' => $subarea1->id
        ]);

        $question3 = Question::create([
            'name' => "1.3 Metas y Objetivos Institucionales",
            'id_area' => $area1->id,
            'id_subarea' => $subarea1->id
        ]);

        $question4 = Question::create([
            'name' => "1.4 Planeación Estratégica u Operativa",
            'id_area' => $area1->id,
            'id_subarea' => $subarea1->id
        ]);

        $question5 = Question::create([
            'name' => "1.5 Diagnóstico o Conocimiento de la Problemática que Atienden",
            'id_area' => $area1->id,
            'id_subarea' => $subarea2->id
        ]);

        $question6 = Question::create([
            'name' => "1.6 Uso y Desarrollo de Procesos Organizacionales",
            'id_area' => $area1->id,
            'id_subarea' => $subarea2->id
        ]);

        $question7 = Question::create([
            'name' => "1.7 Bases de Datos y Administración de Reportes",
            'id_area' => $area1->id,
            'id_subarea' => $subarea2->id
        ]);

        $question8 = Question::create([
            'name' => "1.8 Estructura del Órgano de Gobierno",
            'id_area' => $area1->id,
            'id_subarea' => $subarea3->id
        ]);

        $question9 = Question::create([
            'name' => "1.9 Participación, Apoyo y Compromiso del Consejo",
            'id_area' => $area1->id,
            'id_subarea' => $subarea3->id
        ]);

        $question10 = Question::create([
            'name' => "1.10 Participación del Consejo en la Generación Ingresos",
            'id_area' => $area1->id,
            'id_subarea' => $subarea3->id
        ]);

        $question11 = Question::create([
            'name' => "1.11 Evaluación del Consejo",
            'id_area' => $area1->id,
            'id_subarea' => $subarea3->id
        ]);

        $question12 = Question::create([
            'name' => "1.12 Estructura del Equipo Directivo",
            'id_area' => $area1->id,
            'id_subarea' => $subarea4->id
        ]);

        $question13 = Question::create([
            'name' => "1.13 Experiencia en el Sector de Personal de Primer Nivel",
            'id_area' => $area1->id,
            'id_subarea' => $subarea4->id
        ]);

        $question14 = Question::create([
            'name' => "1.14 Liderazgo Personal y Organizacional",
            'id_area' => $area1->id,
            'id_subarea' => $subarea4->id
        ]);

        $question15 = Question::create([
            'name' => "1.15 Pasión y Visión",
            'id_area' => $area1->id,
            'id_subarea' => $subarea4->id
        ]);

        $question16 = Question::create([
            'name' => "2.1 Plan para la Generación de Ingresos",
            'id_area' => $area2->id,
            'id_subarea' => $subarea5->id
        ]);

        $question17 = Question::create([
            'name' => "2.2 Relación de Fuentes de Ingresos",
            'id_area' => $area2->id,
            'id_subarea' => $subarea5->id
        ]);

        $question18 = Question::create([
            'name' => "2.3 Personal para la Generación de Ingresos",
            'id_area' => $area2->id,
            'id_subarea' => $subarea5->id
        ]);

        $question19 = Question::create([
            'name' => "2.4 Herramientas para la Generacion de Ingresos",
            'id_area' => $area2->id,
            'id_subarea' => $subarea5->id
        ]);

        $question20 = Question::create([
            'name' => "2.5 Actividades Internas para la Generación de Ingresos",
            'id_area' => $area2->id,
            'id_subarea' => $subarea6->id
        ]);

        $question21 = Question::create([
            'name' => "2.6 Rentabilidad de las Actividades y Proyectos",
            'id_area' => $area2->id,
            'id_subarea' => $subarea6->id
        ]);

        $question22 = Question::create([
            'name' => "2.7 Relación de Donantes",
            'id_area' => $area2->id,
            'id_subarea' => $subarea6->id
        ]);

        $question23 = Question::create([
            'name' => "2.8 Plan de Captación y Seguimiento a Donantes",
            'id_area' => $area2->id,
            'id_subarea' => $subarea6->id
        ]);

        $question24 = Question::create([
            'name' => "2.9 Fondo Patrimonial",
            'id_area' => $area2->id,
            'id_subarea' => $subarea7->id
        ]);

        $question25 = Question::create([
            'name' => "2.10 Políticas de Administración del Patrimonio",
            'id_area' => $area2->id,
            'id_subarea' => $subarea7->id
        ]);

        $question26 = Question::create([
            'name' => "2.11 Incremento del Patrimonio",
            'id_area' => $area2->id,
            'id_subarea' => $subarea7->id
        ]);

        $question27 = Question::create([
            'name' => "3.1 Comunicación Organizacional",
            'id_area' => $area3->id,
            'id_subarea' => $subarea8->id
        ]);

        $question28 = Question::create([
            'name' => "3.2 Comité de Finanzas",
            'id_area' => $area3->id,
            'id_subarea' => $subarea9->id
        ]);

        $question29 = Question::create([
            'name' => "3.3 Informe Anual",
            'id_area' => $area3->id,
            'id_subarea' => $subarea9->id
        ]);

        $question30 = Question::create([
            'name' => "3.4 Aviso de Privacidad",
            'id_area' => $area3->id,
            'id_subarea' => $subarea9->id
        ]);

        $question31 = Question::create([
            'name' => "3.5 Certificaciones, Membresías, Evaluaciones",
            'id_area' => $area3->id,
            'id_subarea' => $subarea9->id
        ]);

        $question32 = Question::create([
            'name' => "3.6 Material de Comunicación",
            'id_area' => $area3->id,
            'id_subarea' => $subarea10->id
        ]);

        $question33 = Question::create([
            'name' => "3.7 Imagen",
            'id_area' => $area3->id,
            'id_subarea' => $subarea10->id
        ]);

        $question34 = Question::create([
            'name' => "3.8 Página Web y Redes Sociales",
            'id_area' => $area3->id,
            'id_subarea' => $subarea10->id
        ]);

        $question35 = Question::create([
            'name' => "4.1 Planeación Financiera y Presupuesto",
            'id_area' => $area4->id,
            'id_subarea' => $subarea11->id
        ]);

        $question36 = Question::create([
            'name' => "4.2 Administración de operaciones Financieras",
            'id_area' => $area4->id,
            'id_subarea' => $subarea11->id
        ]);

        $question37 = Question::create([
            'name' => "4.3 Información Financiera",
            'id_area' => $area4->id,
            'id_subarea' => $subarea11->id
        ]);

        $question38 = Question::create([
            'name' => "4.4 Procesos y Políticas",
            'id_area' => $area4->id,
            'id_subarea' => $subarea11->id
        ]);

        $question39 = Question::create([
            'name' => "4.5 Diseño Organizacional",
            'id_area' => $area4->id,
            'id_subarea' => $subarea12->id
        ]);

        $question40 = Question::create([
            'name' => "4.6 Administración de Recursos Humanos",
            'id_area' => $area4->id,
            'id_subarea' => $subarea12->id
        ]);

        $question41 = Question::create([
            'name' => "4.7 Condiciones Laborales",
            'id_area' => $area4->id,
            'id_subarea' => $subarea12->id
        ]);

        $question42 = Question::create([
            'name' => "4.8 Evaluación de Desempeño",
            'id_area' => $area4->id,
            'id_subarea' => $subarea12->id
        ]);

        $question43 = Question::create([
            'name' => "4.9 Capacitación al Personal",
            'id_area' => $area4->id,
            'id_subarea' => $subarea12->id
        ]);

        $question44 = Question::create([
            'name' => "4.10 Voluntarios",
            'id_area' => $area4->id,
            'id_subarea' => $subarea12->id
        ]);

        $question45 = Question::create([
            'name' => "4.11 Instalaciones",
            'id_area' => $area4->id,
            'id_subarea' => $subarea13->id
        ]);

        $question46 = Question::create([
            'name' => "4.12 Herramientas de Trabajo",
            'id_area' => $area4->id,
            'id_subarea' => $subarea13->id
        ]);

        $question47= Question::create([
            'name' => "4.13 Representación Legal",
            'id_area' => $area4->id,
            'id_subarea' => $subarea14->id
        ]);

        $question48 = Question::create([
            'name' => "4.14 Donataria Autorizada Nacional e Internacional",
            'id_area' => $area4->id,
            'id_subarea' => $subarea14->id
        ]);

        $question49 = Question::create([
            'name' => "4.15 Cumplimiento de Obligaciones",
            'id_area' => $area4->id,
            'id_subarea' => $subarea14->id
        ]);

        $question50 = Question::create([
            'name' => "4.16 Asuntos Laborales, Mercantiles, Civiles y de Propiedad Intelectual.",
            'id_area' => $area4->id,
            'id_subarea' => $subarea14->id
        ]);

        $question51 = Question::create([
            'name' => "5.1 Conocimiento de la Problematica que se Atiende",
            'id_area' => $area5->id,
            'id_subarea' => $subarea15->id
        ]);

        $question52 = Question::create([
            'name' => "5.2 Diseño de Programas Institucionales (Modelo de Atención)",
            'id_area' => $area5->id,
            'id_subarea' => $subarea15->id
        ]);

        $question53 = Question::create([
            'name' => "5.3 Planeación Operativa",
            'id_area' => $area5->id,
            'id_subarea' => $subarea15->id
        ]);

        $question54 = Question::create([
            'name' => "5.4 Políticas de Operación",
            'id_area' => $area5->id,
            'id_subarea' => $subarea15->id
        ]);

        $question55 = Question::create([
            'name' => "5.5 Niveles de Personal Operativo",
            'id_area' => $area5->id,
            'id_subarea' => $subarea16->id
        ]);

        $question56 = Question::create([
            'name' => "5.6 Ejecución de los Programas",
            'id_area' => $area5->id,
            'id_subarea' => $subarea16->id
        ]);

        $question57 = Question::create([
            'name' => "5.7 Registros Operativos",
            'id_area' => $area5->id,
            'id_subarea' => $subarea16->id
        ]);

        $question58 = Question::create([
            'name' => "5.8 Comunicación con los Beneficiarios",
            'id_area' => $area5->id,
            'id_subarea' => $subarea16->id
        ]);

        $question59 = Question::create([
            'name' => "5.9 Alianzas Institucionales para la Operación ",
            'id_area' => $area5->id,
            'id_subarea' => $subarea16->id
        ]);

        $question60 = Question::create([
            'name' => "5.10 Análisis Comparativo de Programas",
            'id_area' => $area5->id,
            'id_subarea' => $subarea17->id
        ]);

        $question61 = Question::create([
            'name' => "5.11 Evaluación de Resultados ",
            'id_area' => $area5->id,
            'id_subarea' => $subarea17->id
        ]);

        $question62 = Question::create([
            'name' => "5.12 Ajuste de Programa",
            'id_area' => $area5->id,
            'id_subarea' => $subarea17->id
        ]);

        
        // Response

        Response::create([
            'name' => "No existe una Misión Institucional. Cuentan con diferentes misiones y no han establecido alguna institucional.",
            'number' => 1,
            'id_question' => $question1->id
        ]);

        Response::create([
            'name' => "La organización cuenta con una Misión pero no es conocida por el equipo de trabajo. Sus acciones y modo de operación no son congruentes con la Misión.",
            'number' => 2,
            'id_question' => $question1->id
        ]);

        Response::create([
            'name' => "La organización cuenta con una Misión que define claramente la razón de ser, población objetivo y estrategia a seguir, de una manera breve y comprensible.  El equipo de trabajo comprende como aporta su labor al cumplimiento de la misma. Se toma en cuenta al elaborar su Planeación Estratégica.",
            'number' => 3,
            'id_question' => $question1->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question1->id
        ]);

        Response::create([
            'name' => "No existe una Visión institucional por escrito.Su Visión está mal redactada (no es Visión).",
            'number' => 1,
            'id_question' => $question2->id
        ]);

        Response::create([
            'name' => "La organización cuenta con una Visión y refleja a lo que la organización se quiere convertir.",
            'number' => 2,
            'id_question' => $question2->id
        ]);

        Response::create([
            'name' => "La organización cuenta con una Visión refleja lo que la institución quiere lograr y está ligada a una fecha determinada. El equipo de trabajo comprende cómo su labor aporta al cumplimiento de la misma.",
            'number' => 3,
            'id_question' => $question2->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question2->id
        ]);

        Response::create([
            'name' => "No han desarrollado ni metas, ni objetivos en la institución. Algunas áreas definen sus metas y objetivos.",
            'number' => 1,
            'id_question' => $question3->id
        ]);

        Response::create([
            'name' => "La organización cuenta con metas y objetivos los cuales no han sido revisados, ni actualizados, por lo que ya no aplica a la realidad actual de la institución. Los objetivos y metas están solamente establecidas por áreas",
            'number' => 2,
            'id_question' => $question3->id
        ]);

        Response::create([
            'name' => "Cuentan con 3 objetivos mínimos y máximo los cuáles están perfectamente descritos y redactados, reflejando qué se quiere lograr. Las acciones están alineadas a la solución de un problema detectado por la institución. Su cumplimiento debe ser verificable. Están diseñandos para que se cumplan anualmente.",
            'number' => 3,
            'id_question' => $question3->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question3->id
        ]);

        Response::create([
            'name' => "No han desarrollado ni Planeación Estratégica, ni Operativa. ",
            'number' => 1,
            'id_question' => $question4->id
        ]);

        Response::create([
            'name' => "Cuenta con planeaciones a corto o mediano plazo, generalmente es operativa y sólo algunos colaboradores la elaboran, o bien,  son independientes de cada área y no están alineadas a un objetivo o estrategia institucional. ",
            'number' => 2,
            'id_question' => $question4->id
        ]);

        Response::create([
            'name' => "Se lleva a cabo la planeación de forma periódica con análisis FODA (Fortalezas, Oportunidades, Debilidades y Amenazas); Se realizan revisiones y ajustes de manera programada, Equipo Operativo, Directivos y Consejo conocen la Planeación y revisan su cumplimiento.",
            'number' => 3,
            'id_question' => $question4->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question4->id
        ]);

        Response::create([
            'name' => "No cuentan con un diagnóstico o información que ayude a detectar la problemática que atienden.  La organización empieza por una buena intención.",
            'number' => 1,
            'id_question' => $question5->id
        ]);

        Response::create([
            'name' => "La organización conoce la problemática que atiende, sin embargo, no cuentan con un diagnóstico sustentado que haya servido como base para desarrollar su modelo de atención; Atienden la problemática, sin embargo, ofrecen servicios que no corresponden a su razón de ser y a su misión; Carecen de alianzas estratégicas para fortalecer sus programas o servicios para atender la problematica.",
            'number' => 2,
            'id_question' => $question5->id
        ]);

        Response::create([
            'name' => "Conocimiento de la problemática que atienden en todo su contexto, económico, social, político; Tiene alianzas con otras instituciones participantes en la misma problemática; Tanto órgano de gobierno como el equipo de colaboradores entienden la problemática y enfocan su trabajo a combatirla de manera eficiente; La organización participa en foros, talleres, cursos y seminarios de actualización de la problematica para dar solución o mejor atención a beneficiarios.",
            'number' => 3,
            'id_question' => $question5->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question5->id
        ]);

        Response::create([
            'name' => "No se cuenta con procesos por escrito. Si existen procesos por escrito, el equipo no los conoce y no los aplica.",
            'number' => 1,
            'id_question' => $question6->id
        ]);

        Response::create([
            'name' => "La organización cuenta con procesos en algunas área, sin embargo, estan desactualizados. El equipo no sigue los procesos establecidos.",
            'number' => 2,
            'id_question' => $question6->id
        ]);

        Response::create([
            'name' => "La organización cuenta con procesos formales por escrito en todas las áreas. Los procesos son conocidos y utilizados por los colaboradores asegurando la eficiencia de la organización; Los procesos son revisados y actualizados periódicamente.",
            'number' => 3,
            'id_question' => $question6->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question6->id
        ]);

        Response::create([
            'name' => "La organización no cuenta con reportes de actividades ni de  resultados y la información que existe no es respaldada.",
            'number' => 1,
            'id_question' => $question7->id
        ]);

        Response::create([
            'name' => "Los colaboradores realizan reportes de actividades y resultados esporádicamente y no es en todas las áreas. Los reportes y las actividades no se encuentran alineadas a los objetivos o metas a cumplir. No son revisadas por Coordinadores o Directores. ",
            'number' => 2,
            'id_question' => $question7->id
        ]);

        Response::create([
            'name' => "Los colaboradores realizan reportes de acciones y resultados por escrito y de manera periódica. Las bases de datos se encuentran actualizadas, bien diseñadas, útiles y prácticas y de acuerdo con las necesidades.  Existe un respaldo de la información institucional (digital o impresa).",
            'number' => 3,
            'id_question' => $question7->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question7->id
        ]);

        Response::create([
            'name' => "Cuentan con un Consejo para cumplir los requisitos de Ley (A.C. O A.B.P), más no es activo. Sólo uno o dos Miembros del Consejo apoyan la causa y están compormetidos. ",
            'number' => 1,
            'id_question' => $question8->id
        ]);

        Response::create([
            'name' => "La institución cuenta con un órgano de gobierno que por ley le corresponden. Se reúnen esporádicamente en el año y no hay mucho quorum en las reuniones de Consejo. No documentan sus reuniones, ni acuerdos tomados. La minoría es activo en procuración de fondos y en otros asuntos.",
            'number' => 2,
            'id_question' => $question8->id
        ]);

        Response::create([
            'name' => "La institución cuenta con un órgano de gobierno que por ley le corresponden. Los miembros del órgano de gobierno se organizan en Comités para atender las necesidades prioritarias de la Organización. Existe un órgano o comité dedicado a la vigilancia y rendición de cuentas (Tesorero o Comité de Finanzas). Se reunen periódicamente para revisar el cumplimiento de la Planeación y Objetivos establecidos. La mayoría de los miembros asisten y documentan sus reuniones en minuta y se documentan acuerdos. Ningun miembro del Consejo opera. Todos toman decisiones y se realiza votación. Los miembros del Consejo cuentan con experiencia en diferentes ramas.",
            'number' => 3,
            'id_question' => $question8->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question8->id
        ]);

        Response::create([
            'name' => "El órgano de gobierno no tiene presencia, no se reúne en sesiones y no muestra compromiso hacia la organización.",
            'number' => 1,
            'id_question' => $question9->id
        ]);

        Response::create([
            'name' => "Se cumple con el quorum establecido en las sesiones del órgano de gobierno y comités. Participa de forma limitada en la planeación estratégica. Brinda poca dirección y apoyo al staff a través de su Director o de los miembros participantes en los comités. ",
            'number' => 2,
            'id_question' => $question9->id
        ]);

        Response::create([
            'name' => "Se cumple con el quorum establecido en las sesiones de los órganos de gobierno y comités. Participa en la planeación operativa y administrativa de forma muy puntual y estratégica. Brinda siempre dirección y apoyo al staff a través de su Director o de los miembros participantes en los comités. Los miembros funcionan como embajadores de la institución y reflejan con sentido de pertenencia. Respetan la función del equipo operativo y no intervienen más de lo necesario.",
            'number' => 3,
            'id_question' => $question9->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question9->id
        ]);

        Response::create([
            'name' => "Participación nula de los miembros del Consejo en la generación de ingresos.",
            'number' => 1,
            'id_question' => $question10->id
        ]);

        Response::create([
            'name' => "Pocos miembros (menos del 50% y al menos 1) reconocen su obligación de participar de forma activa en l generación de ingresos. Pocos miembros (menos del 50% y al menos 1) participan ya sea otorgando donativos personales o atrayendo donantes.",
            'number' => 2,
            'id_question' => $question10->id
        ]);

        Response::create([
            'name' => "El 100% de los miembros reconoces su obligación de participar de forma activa en la generación de ingresos. Todos participan ya sea otorgando donativos personales y atrayendo donantes.",
            'number' => 3,
            'id_question' => $question10->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question10->id
        ]);

        Response::create([
            'name' => "El Consejo no se evalúa y nunca se renueva.  Siguen siendo sus fundadores o el mismo Consejo lleva mucho tiempo.",
            'number' => 1,
            'id_question' => $question11->id
        ]);

        Response::create([
            'name' => "El Consejo se reune cada determinado tiempo. Revisan aspectos importantes de la organización (finanzas, resultados, planeaciones). No se autoevaluan de acuerdo a los objetivos planteados con anterioridad.",
            'number' => 2,
            'id_question' => $question11->id
        ]);

        Response::create([
            'name' => "El Consejo se renueva cada determinado tiempo. Pasa por un proceso de selección para que seas miembro; Los miembros del Consejo se evalúan según el Manual o el cumplimiento de sus responsabilidades.",
            'number' => 3,
            'id_question' => $question11->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question11->id
        ]);

        Response::create([
            'name' => "No hay una estructura definida, o bien, hay una estructura definida pero es incongruente.",
            'number' => 1,
            'id_question' => $question12->id
        ]);

        Response::create([
            'name' => "La estructura directiva es congruente y gran parte de sus puestos están ocupadas. Sus funciones están definidas pero no son totalmente claras. La estructura directiva existe pero resulta insuficiente o incongruente con los objetivos de la OSC.",
            'number' => 2,
            'id_question' => $question12->id
        ]);

        Response::create([
            'name' => "La estructura directiva es congruente y el 100% de sus puestos están ocupadas. Existe descentralización de funciones. Sus funciones son congruentes y claramente definidas y son aplicadas de manera rigurosa y existe evidencia de esto.",
            'number' => 3,
            'id_question' => $question12->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question12->id
        ]);

        Response::create([
            'name' => "No cuentan con experiencia en el sector ni formación alieneadas a los fines de la organización.",
            'number' => 1,
            'id_question' => $question13->id
        ]);

        Response::create([
            'name' => "Cuentan con los conocimientos para dirigir la organización, ya que conoce la problemática que se atiende. Presenta áreas de oportunidad para generar ingresos y crear nuevas estrategias para incrementar el impacto de la organización.",
            'number' => 2,
            'id_question' => $question13->id
        ]);

        Response::create([
            'name' => "Cuentan con formación en el sector, así como con habilidades gerenciales para ejecutar sus responsabilidades. Ha sido evaluado satisfactoriamente en las competencias requeridas en un proceso formal. Ha colaborado profesionalmente en instituciones del sector social o afines a su labor por un mínimo de 3 años. Es reconocido en su campo de acción. Sus estrategias están encaminadas a que la organización crezca y tenga impacto.",
            'number' => 3,
            'id_question' => $question13->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question13->id
        ]);

        Response::create([
            'name' => "No existe delegación efectiva de funciones al resto del personal. No establece relaciones ganar/ganar, no busca oportunidades, ni motiva al personal.",
            'number' => 1,
            'id_question' => $question14->id
        ]);

        Response::create([
            'name' => "Establece esporádicamente relaciones ganar/ganar de forma exitosa, de manera interna y externa. No ha logrado delegar de forma efectiva actividades a otros miembros de la organización. Su relación con el Consejo es limitada para solictar su apoyo.",
            'number' => 2,
            'id_question' => $question14->id
        ]);

        Response::create([
            'name' => "Establece constantemente relaciones ganar/ganar de forma exitosa, de manera interna y externa. Motiva a los colaboradores de manera sistemática a través de mensajes positivos. Delega de forma efectiva actividades a otros miembros de la organización. Busca  y encuentra oportunidades especiales como promover el desarrollo de su gente. Es un enlace efectivo entre el Equipo Operativo - Consejo, así como con la comunidad y aliados estratégicos y donantes.",
            'number' => 3,
            'id_question' => $question14->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question14->id
        ]);

        Response::create([
            'name' => "Menos del 30% del personal expresa opiniones positivas sobre el desempeño del Director y las funciones que realiza para alcanzar los objetivos de la organización y cumplir con la misión",
            'number' => 1,
            'id_question' => $question15->id
        ]);

        Response::create([
            'name' => "Muestra limitadamente su compromiso con la institución y su razón de ser. Articula continuamente acciones para lograr los objetivos. Entre el 45% y 60% del personal de trabajo expresa oponiones positivas sobre el compromiso del Director. El Consejo se muestra conforme con su trabajo, sin embargo, acepta que requiere más empuje o en su caso un cambio.",
            'number' => 2,
            'id_question' => $question15->id
        ]);

        Response::create([
            'name' => "Muestra constantemente sus compromiso con las institución y su razón de ser. Articula constantee y continuamente acciones para lograr los objetivos. Entre el 80% y 100% del personal de trabajo expresa opiniones positivas sobre el compromiso del Director. Es ambicioso sobre el futuro de la organización y tiene ideas innovadoras. El consejo tiene una opinión positiva sobre su desempeño.",
            'number' => 3,
            'id_question' => $question15->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question15->id
        ]);

        Response::create([
            'name' => "No existe un plan formal de generación de ingresos.",
            'number' => 1,
            'id_question' => $question16->id
        ]);

        Response::create([
            'name' => "La organización no cuenta con un plan formal de generación de ingresos. Su procuración se basa en los donantes existentes sin tener una estrategia para procurtar. Procuran recursos mes con mes sin tomar en cuenta el presupuesto (generalmente no tienen). Pese a que no tienen donativos mensuales, no tienen documentado convocatorias, eventos y otras estrategias para incrementar los ingresos.",
            'number' => 2,
            'id_question' => $question16->id
        ]);

        Response::create([
            'name' => "La organización cuenta con un plan formal de generación de ingresos. Cuenta con metar, estrategias y público meta. Se considera un cronograma de trabajo. Se contemplan metar intermedias, por ej. Contactados, propuestas o convocatorias presentadas, etc. Está segmentado por fuente y por montos. Se contempla el cultivo de nuevos donantes y renovación de los actuales. Cuentan con criterios de evaluación por parte del Consejo y Director.",
            'number' => 3,
            'id_question' => $question16->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question16->id
        ]);

        Response::create([
            'name' => "La fuente de ingreso es principalmente el Presidente del Consejo o un sólo donante del sector privado.",
            'number' => 1,
            'id_question' => $question17->id
        ]);

        Response::create([
            'name' => "Entre el 50-60% de los ingresos son recibidos por donativos.  Entre el 25% y 30% de los ingresos son generados por la organización a través de cuotas de recuperación, bazares, ventas, etc. Entre el 15% y 25% de los ingresos son generados a través de convocatorias de financiamiento.  ",
            'number' => 2,
            'id_question' => $question17->id
        ]);

        Response::create([
            'name' => "Entre el 50-60% de los ingresos son recibidos por donativos. Entre el 25% y 30% de los ingresos son generados por la organización a través de cuotas de recuperación, bazares, ventas, etc.  Entre el 15% y 25% de los ingresos son generados a través de convocatorias de financiamiento.  El ingreso por actividades comerciales no supera el 10% de los ingresos totales. Existe algún producto financiero que genera utilidad.",
            'number' => 3,
            'id_question' => $question17->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question17->id
        ]);

        Response::create([
            'name' => "No hay persona que dedique tiempo a la generación de ingresos, suele ser trabajo realizado por el Director o alguien del Consejo.",
            'number' => 1,
            'id_question' => $question18->id
        ]);

        Response::create([
            'name' => "Existe una persona que dedica horas específicas a esta área como parte del equipo de trabajo. Cuenta con experiencia para cumplir con la labor. Su trabajo se limita a dar continuidad a donantes existentes y no amplia la base de donantes. Carece de creatividad y/o inicitaiva para nuevas campañas o actividades para generar ingresos; No hace alianza con miembros del Consejo o solamente da seguimiento a lo ya procurado.",
            'number' => 2,
            'id_question' => $question18->id
        ]);

        Response::create([
            'name' => "Existe una persona que dedica horas específicas a esta acción. Cuenta con experiencia y el perfil para cumplir con la labor. El o los responsables tienen la capacidad de generar relaciones y campañas financieras a largo plazo. Los logros del responsable son mayores a la inversión en el área. Cuenta con la capacidad para crear nuevas estrategias de procuración e implementarlas. Innova en el área e invita al equipo de trabajo a participar. Los logros son sustentables y estables a partir del 3er año de que se implementó el área de procuración. Generalmente alcanza sus metas de procuración ya sea en efectivo o especie. Más del 50% del equipo de trabajo apoya el área de procuración.",
            'number' => 3,
            'id_question' => $question18->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question18->id
        ]);

        Response::create([
            'name' => "No existen herramientas para la generación de ingresos, o bien sólo las básicas, línea telefónica, internet y una computadora ineficiente..",
            'number' => 1,
            'id_question' => $question19->id
        ]);

        Response::create([
            'name' => "Cuentan con: Sistema de correo directo. Sistema de donativos con tarjeta de crédito o débito. Sistema de donativos en línea. El área responsable cuenta con equipo de oficina, mobiliario y vehículos suficientes para realizar sus actividades. Las herramientas son congruentes con las necesidades de ingresos. ",
            'number' => 2,
            'id_question' => $question19->id
        ]);

        Response::create([
            'name' => "Cuentan con: Sistema de correo directo. Sistema de donativos con tarjeta de crédito o débito. Sistema de donativos en línea. El área responsable cuenta con equipo de oficina, mobiliario y vehículos suficientes y de calidad para realizar sus actividades. Las herramientas son congruentes con las necesidades de ingresos. Sistema de administración de datos y registro electrónico de las bases de datos con la información histórica y actualizada. Gracias al conocimiento de la 'marca' o logo han logrado patrocinios para eventos.",
            'number' => 3,
            'id_question' => $question19->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question19->id
        ]);

        Response::create([
            'name' => "No cuentan con actividades internas de generación de ingresos.",
            'number' => 1,
            'id_question' => $question20->id
        ]);

        Response::create([
            'name' => "Las actividades para generar ingresos son esporádicas sin ser planeadas, pese a que son rentables, no tienen un seguimiento para que logren ser posicionadas. Cuentan con una actividad comercial para generar ingresos.",
            'number' => 2,
            'id_question' => $question20->id
        ]);

        Response::create([
            'name' => "Actividades planeadas de forma anual y con cronograma. Actividades con  metas ambiciosas pero razonables. Son congruentes con la razón de ser de la organización. Diversidad de actividades (bazares, cuotas de recuperación, intereses generados por patrimonio, venta de productos, etc.). Actividades son recurrentes y se han posicionado entre el sector y la comunidad.",
            'number' => 3,
            'id_question' => $question20->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question20->id
        ]);

        Response::create([
            'name' => "El costo para su realización representa más del 50% de lo que se recauda. La realización de solamente un evento para recaurdar fondos para la operación. Nunca han tenido eventos a beneficio.",
            'number' => 1,
            'id_question' => $question21->id
        ]);

        Response::create([
            'name' => "Las Actividades para llevar a cabo el evento a beneficio debilita la operación de la organización y carecen de personal para llevarlo a cabo de manera eficiente. Cuentan con apoyo de parte de al menos un patrocinador oficial. El costo para su realización no representa más del 35% de lo que se recauda.  ",
            'number' => 2,
            'id_question' => $question21->id
        ]);

        Response::create([
            'name' => "Actividades no debilitan la operación de los programas. Cuentan con varios patrocinadores oficiales. El costo para su realización no representa más del 20% de lo que se recauda.",
            'number' => 3,
            'id_question' => $question21->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question21->id
        ]);

        Response::create([
            'name' => "Su base de donantes esta limitada, principalmente 2 ó 3 empresas o el mismo Consejo.",
            'number' => 1,
            'id_question' => $question22->id
        ]);

        Response::create([
            'name' => "Diversificación básica de sectores donantes: 3 de las 5 siguientes: a. Empresas, b.Fundaciones, c.Personas físicas, d. Gobierno  (recurrentes o únicos).",
            'number' => 2,
            'id_question' => $question22->id
        ]);

        Response::create([
            'name' => "Gran diversificación de sectores donantes: a. Empresas, b. Fundaciones, c. Personas físicas (recurrentes o únicos), d. Gobierno, e.especie, f. Internacionales. Gran diversificación de donates dentro de cada uno de los sectores. Existen políticas para la recepción de donativos en especie.",
            'number' => 3,
            'id_question' => $question22->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question22->id
        ]);

        Response::create([
            'name' => "La organización no contempla el seguimiento a donantes.",
            'number' => 1,
            'id_question' => $question23->id
        ]);

        Response::create([
            'name' => "El área ocasionalmente da seguimiento a sus donantes para cultivar su permanencia en la institución. No tiene contacto continuo con donantes para informar resultados o agradecer. Carece de atención personalizada es masiva para informar.",
            'number' => 2,
            'id_question' => $question23->id
        ]);

        Response::create([
            'name' => "Cuenta con un Plan:  Anual. Con metas y actividades establecidas. Alineado con el plan estratégico. Con definición de actividades personalizadas. Se realizan monitoreos y seguimientos programados.",
            'number' => 3,
            'id_question' => $question23->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question23->id
        ]);

        Response::create([
            'name' => "No cuentan con fondo patrimonial. No se cuenta con la capacidad, ni la estrategia para conformarlo.",
            'number' => 1,
            'id_question' => $question24->id
        ]);

        Response::create([
            'name' => "La organización ha iniciado a conformar su fondo patrimonial. Existen fondos patrimoniales en efectivo equivalentes a medio año de operación. Se cuenta con inmuebles como parte del patrimonio que ayudan a reducir costos, o bien a incrementar los ingresos.",
            'number' => 2,
            'id_question' => $question24->id
        ]);

        Response::create([
            'name' => "La organización cuenta con un fondo patrimonial en efectivo equivalente a 1 - 2 años de operación. Se cuenta con inmuebles como parte del patrimonio que ayudan a reducir costos y a incrementar los ingresos. Cuenta con un plan o estrategia para incrementarlo.",
            'number' => 3,
            'id_question' => $question24->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question24->id
        ]);

        Response::create([
            'name' => "No existen politicas de administración del patrimonio.",
            'number' => 1,
            'id_question' => $question25->id
        ]);

        Response::create([
            'name' => "Las políticas de administración del patrimonio están entendidas por el órgano de gobierno actual, aún no se han establecido por escrito. Las políticas de amisnitración del patrimonio no siempre se cumplen y no se les da un seguimiento y /o actualización.",
            'number' => 2,
            'id_question' => $question25->id
        ]);

        Response::create([
            'name' => "Políticas:  Definidas por escrito. Actualizadas. Con seguimiento por parte del órgano de gobierno. Se ejecutan de manera rigurosa. Incluyen límites de transferencia de fondos e inversiones. Incluye administración, venta, renta y uso de inmuebles. Incluye administración y uso de intereses generados. Indican con claridad los procedimientos para incrementar el patrimonio, así como las metas anuales.",
            'number' => 3,
            'id_question' => $question25->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question25->id
        ]);

        Response::create([
            'name' => "No existe conciencia de la importancia de crear o incrementar el Fondo Patrimonial.",
            'number' => 1,
            'id_question' => $question26->id
        ]);

        Response::create([
            'name' => "El Consejo tiene el interés de crear un fondo patrimonial y ha iniciado algunas acciones para conformarlo. Sin embargo, carece de planeación y metas especificas anuales, mismas que se encuentran en proceso. ",
            'number' => 2,
            'id_question' => $question26->id
        ]);

        Response::create([
            'name' => "La decisión sobre el posible incremento del patrimonio se determina durante la revisión de la Planeción Anual. Se planean y ejecutan actividades especiales anuales para incrementar el patrimonio. El 10% de ingresos planeados son para el incremento de patrimonio.",
            'number' => 3,
            'id_question' => $question26->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question26->id
        ]);

        Response::create([
            'name' => "La organización carece de comunicación entre las áreas de la organización. No cuentan con mecanismos de comunicación interna (no hay reuniones de equipo y cada quien es independiente). Sólo el Director reporta al Consejo, esporádicamente. Carecen de protocolo para atender a población en general, posibles donantes o voluntarios.",
            'number' => 1,
            'id_question' => $question27->id
        ]);

        Response::create([
            'name' => "Existe comunicación entre las áreas pero es informal, no se programan reuniones de equipo para analizar avances, si las hay, son esporádicas. Se contempla la utilización de diversos medios. El equipo hace uso de la identidad institucional en presentaciones, cartas y correos, sin embargo, no tienen versión oficial y su imagen no esta unificada, ni en tarjetas de presentación, correo, presentaciones, etc. El uso de prendas o insumos con la imagen institucional es sólo para ocasiones especiales.",
            'number' => 2,
            'id_question' => $question27->id
        ]);

        Response::create([
            'name' => "Cuentan con elementos gráficos en las instalaciones que promueven la cultura organizacional y sentido de identidad. El equipo hace uso de logotipo y slogans en presentaciones, cartas y correos. Se promueve el uso de prendas y artículos con la imagen institucional para trabajar en la institución. Se cuenta con un pizarrón o boletín que permite al equipo ponerse al día sobre la información más importantes. La información de carácter general se difunde por medio de comunicados formales. Se realizan juntas programadas y periódicas para compartir la información general del área e institución. Se generan boletines de forma programada y periódica.",
            'number' => 3,
            'id_question' => $question27->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question27->id
        ]);

        Response::create([
            'name' => "No cuentan con Comité de Finanzas.",
            'number' => 1,
            'id_question' => $question28->id
        ]);

        Response::create([
            'name' => "Sólo una persona en el Consejo es quien supervisa las finanzas. Se revisan mensualmente ingresos y egresos, sin tomar en cuenta el presupuesto.",
            'number' => 2,
            'id_question' => $question28->id
        ]);

        Response::create([
            'name' => "Cuenta con un Comité de Finanzas que genera políticas financieras y reperesenta a la administración y al órgano de gobierno. El Comité da seguimiento mensual o trimestralemente a las finanzas. Aprueba presupuestos con base a la planeación y a la proyección a futuro. Conocen los planes financieros alternativos.",
            'number' => 3,
            'id_question' => $question28->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question28->id
        ]);

        Response::create([
            'name' => "No cuentan con Informe Anual.",
            'number' => 1,
            'id_question' => $question29->id
        ]);

        Response::create([
            'name' => "Cuenta con informe de actividades. Su informe es muy general, presenta solamente actividades realizadas, más no resultados, el cual no muestra información financiera. Se encuentra de forma digital.",
            'number' => 2,
            'id_question' => $question29->id
        ]);

        Response::create([
            'name' => "Realizan informe anual. Incluye todos los programas con información actualizada, presupuestos y resultados alineados a misión y programas. El reporte anual lleva al menos dos años consecutivos de publicación, se encuentra de forma digital, en la página web y por escrito. El Informe Anual se le da a conocer de form especial a los donantes. El equipo conoce el Informe Anual o en su caso los resultados del año.",
            'number' => 3,
            'id_question' => $question29->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question29->id
        ]);

        Response::create([
            'name' => "No existe aviso de privacidad, ni tiene conocimiento que debe de usarlo.",
            'number' => 1,
            'id_question' => $question30->id
        ]);

        Response::create([
            'name' => "Cuenta con aviso de privacidad. No se implementa ni con beneficiarios, ni con donantes. ",
            'number' => 2,
            'id_question' => $question30->id
        ]);

        Response::create([
            'name' => "Cuenta con aviso de privacidad. Se brinda a las personas que den sus datos personales y a través de los medios que lo requieran. Está actualizado. Existe conocimiento claro de la Ley de Transparencia y de las implicaciones legales sobre el aviso.",
            'number' => 3,
            'id_question' => $question30->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question30->id
        ]);

        Response::create([
            'name' => "No cuentan con certificaciones, reconocimientos o membresias de ningún tipo.",
            'number' => 1,
            'id_question' => $question31->id
        ]);

        Response::create([
            'name' => "La Institución tiene el potencial para tener membresias y certificaciones con aliados estratégicos y no los impulsa. Cuenta por lo menos con 1 certificación o evaluación institucional y/o de transparencia.",
            'number' => 2,
            'id_question' => $question31->id
        ]);

        Response::create([
            'name' => "Cuenta con algún tipo de certificación, evaluación o distintivo. Las certificaciones se encuentran actualizadas (últimos 3 años). Son relevantes y accesibles al público en general.",
            'number' => 3,
            'id_question' => $question31->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question31->id
        ]);

        Response::create([
            'name' => "No existen materiales de comunicación y promoción.",
            'number' => 1,
            'id_question' => $question32->id
        ]);

        Response::create([
            'name' => "Cuentan con algún material de comunicación. Dirigido por lo menos a beneficiarios y donantes. Cuenta con la información de los programas solamente. La presentación de los materiales cuenta con un nivel mínimo de calidad. El material está desactualizado",
            'number' => 2,
            'id_question' => $question32->id
        ]);

        Response::create([
            'name' => "Cuentan con diversos materiales de comunicación, digitales e impresos, son congruentes entre ellos y mantienen una identidad institucional unificada. Los materiales están actualizados con la información de los programas y resultados de impacto de la organización.  La presentación de los materiales cuenta con calidad y refleja el desarrollo y posicionamiento de la marca e imagen. Se han implementado procesos de evaluación interna de los materiales.",
            'number' => 3,
            'id_question' => $question32->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question32->id
        ]);

        Response::create([
            'name' => "No existe ni manual, ni procedimientos o políticas de identidad institucional.",
            'number' => 1,
            'id_question' => $question33->id
        ]);

        Response::create([
            'name' => "Existen políticas y procedimientos de identidad institucional pero no se llevan a cabo, debido a que los colaboradores no tienen conocimiento. Existe un procedimiento de validación informal por parte del algún responsable del área de comunicación.",
            'number' => 2,
            'id_question' => $question33->id
        ]);

        Response::create([
            'name' => "Se cuenta con un manual de identidad o imagen institucional. Las políticas de imagen son conocidas y utilizadas por el personal. Existe un procedimiento de validación para el uso de imagen institucional.",
            'number' => 3,
            'id_question' => $question33->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question33->id
        ]);

        Response::create([
            'name' => "La Organización no cuenta con Página Web, ni presencia en Redes Sociales.",
            'number' => 1,
            'id_question' => $question34->id
        ]);

        Response::create([
            'name' => "Se cuenta con una página web de la organización. La página web cuenta con información relevante pero, es notorio que no está actualizada. La institución cuenta con redes sociales, pero no las utilizan para cumplir sus objetivos o difundir la institución.",
            'number' => 2,
            'id_question' => $question34->id
        ]);

        Response::create([
            'name' => "Se cuenta con una página web de la organización con terminación (.org). La página web es sofisticada, interactiva y con impacto visual que genera interés en quien la visita. La página web cuenta con información actualizada cada mes. Se cuenta con objetivos claros para la página y su funcionalidad es congruente con los mismos. La página web cuenta con un sistema de captura de datos para mantener comunicación o brindar información a través de medios electrónicos.  La organización tiene presencia en al menos 3 redes sociales, la cual se encuentra alineada al plan de comunicación.",
            'number' => 3,
            'id_question' => $question34->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question34->id
        ]);

        Response::create([
            'name' => "Carecen de Presupuesto Anual. Gastan según los ingresos y las necesidades del mes.",
            'number' => 1,
            'id_question' => $question35->id
        ]);

        Response::create([
            'name' => "Existe planeación presupuestal (un año) aunque no consideran ejercicios anteriores, ni contempla la Planeación Estratégica. Su gasto anual esta basado en el gasto del año anterior. Pudieron haber tenido déficit presupuestario en el último año como máximo.",
            'number' => 2,
            'id_question' => $question35->id
        ]);

        Response::create([
            'name' => "Existe planeación anual de flujo de efectivo considerando minimo 2 años anteriores y la Planeación Estratégica. Presupuesto dividido por áreas y/o programas. No pueden operar en déficit más de un año.",
            'number' => 3,
            'id_question' => $question35->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question35->id
        ]);

        Response::create([
            'name' => "No hay algún sustento de que existan procesos administrativos. La misma persona puede colicitar y aprobar movimiento financieros. No existe un responsable del monitoreo de movimientos financieros. No hay comunicación entre el área de administración y el Consejo (Comité de Finanzas). No existe registro ni documentación de las Operaciones.",
            'number' => 1,
            'id_question' => $question36->id
        ]);

        Response::create([
            'name' => "Existen procesos administrativos aunque no son claros ni son compartidos entre los colaboradores. No se cumplen dichos procesos y no están sujetos a revisión. Operaciones financieras y gastos son aprobadas y solicitadas por personas distintas. Se realizan juntas esporádicas para el seguimiento del presupuesto.",
            'number' => 2,
            'id_question' => $question36->id
        ]);

        Response::create([
            'name' => "Existen procesos administrativos formales, claros y compartidos entre los procesos. Procesos administrativos con indicadores de cumplimiento. Operaciones financieras son aprobadas y solicitadas por personas distintas. Donativos etiquetados son utilizados para el fin propuesto. Se realizan juntas periódicas para el seguimiento del presupuesto. Todas las operaciones financieras se encuentran registradas y correctamente documentadas.",
            'number' => 3,
            'id_question' => $question36->id
        ]);

        Response::create([
            'name' => "",
            'number' => 0,
            'id_question' => $question36->id
        ]);

        Response::create([
            'name' => "El Consejo no revisa las finanzas, solamente son revisadas por personal admnistrativo o Dirección.",
            'number' => 1,
            'id_question' => $question37->id
        ]);

        Response::create([
            'name' => "El Consejo revisa finanzas esporádicamente, sin embargo, sólo conoce de gastos e ingresos, no revisa los gastos basados en el presupuesto.",
            'number' => 2,
            'id_question' => $question37->id
        ]);

        Response::create([
            'name' => "El Consejo monitorea constantemente todos los movimientos financieros de la Institución y es responsable que la información financiera sea presentada en tiempo y en forma a las autoridades correspondientes.",
            'number' => 3,
            'id_question' => $question37->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question37->id
        ]);

        Response::create([
            'name' => "No existen procesos y políticas financieros.",
            'number' => 1,
            'id_question' => $question38->id
        ]);

        Response::create([
            'name' => "Los procesos y políticas financieras están definidos por escrito aunque no son claros, ni están actualizados. Generalmente no se sigues éstas politicas y estos procesos.",
            'number' => 2,
            'id_question' => $question38->id
        ]);

        Response::create([
            'name' => "Los procesos y políticas financieras se encuentran definidos por escrito y toda la organización se alinea a ellos. Los procesos y políticas son revisados anualmente y de ser necesario, modificados.",
            'number' => 3,
            'id_question' => $question38->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question38->id
        ]);

        Response::create([
            'name' => "No existen perfiles de puesto ni estructura Organizacional. Los colaboradores mezclan funciones. Gran parte del equipo es 'todólogo'. Solo el 20% del equipo esta organizado o contemplado en el organigrama.",
            'number' => 1,
            'id_question' => $question39->id
        ]);

        Response::create([
            'name' => "Existen perfiles de puestos. Entre el 40% y el 60% del personal conoce su perfil de puesto, su rol y responsabilidades. Existe un organigrama aunque no está actualizado. Entre el 50% y 69% del personal conoce el organigrama y ubica su puesto dentro del mismo.",
            'number' => 2,
            'id_question' => $question39->id
        ]);

        Response::create([
            'name' => "Existe un formato único de perfil de puestos con áreas de responsabilidad, actividades principales y habilidades requeridas. Entre el 90% y 100% del personal conoce su perfil de puesto, su rol, responsabilidades y el impacto que genera su labor en la organización. Existe un organigrama claro, completo, actualizado y que muestra la interrelación entre áreas. Entre el 90% y el 100% del personal conoce el organigrama y ubica su puesto dentro del mismo.",
            'number' => 3,
            'id_question' => $question39->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question39->id
        ]);

        Response::create([
            'name' => "No existe Administración de Recursos Humanos. No existen procedimientos de reclutamiento y selección del personal.",
            'number' => 1,
            'id_question' => $question40->id
        ]);

        Response::create([
            'name' => "Existe una persona que se encarga de reclutar al personal. El proceso de entrevista para la selección y reclutamiento es muy básico (solicitud de CV y entrevista). ",
            'number' => 2,
            'id_question' => $question40->id
        ]);

        Response::create([
            'name' => "Se cuenta con un área interna responsable de RH capacitada y experimentada en el tema o con el apoyo de un externo especializado. Se utiizan mínimo 3 de las siguientes heramientas para el reclutamiento: entrevista, evaluación de conocimientos, evaluación psicométrica, recomendaciones. Se cuentan con multiples ltiples redes de reclutamiento que son revisadas para desechar o generar nuevas redes (universidades, páginas web, redes sociales, etc.)",
            'number' => 3,
            'id_question' => $question40->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question40->id
        ]);

        Response::create([
            'name' => "El personal no cuenta con ninguna prestación laboral. No están bajo nómina. No se respetan sus horarios de trabajo. Tienen que trabajar horas extras por falta de personal y la organización carece de flexibilidad. La organización tiene mucha rotación de personal por lo menos en una de las áreas. La rotación de personal es constante.",
            'number' => 1,
            'id_question' => $question41->id
        ]);

        Response::create([
            'name' => "El personal cuanta con las prestaciones de ley.",
            'number' => 2,
            'id_question' => $question41->id
        ]);

        Response::create([
            'name' => "El personal cuenta con las prestaciones de ley. Se cuenta con un lugar digno y limpio para trabajar. El personal cuenta con los insumos y herramientas necesarios para desempeñar sus actividades. Tiene un horario de trabajo claramente definido. Es mínimo el porcentaje de rotación de personal.",
            'number' => 3,
            'id_question' => $question41->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question41->id
        ]);

        Response::create([
            'name' => "No se realiza evaluación del desempeño por parte de la Organización.",
            'number' => 1,
            'id_question' => $question42->id
        ]);

        Response::create([
            'name' => "La organización ha realizado evaluaciones de desempeño pero no le han dado seguimiento, no es anual y generalmente no se da a conocer a los empleados.",
            'number' => 2,
            'id_question' => $question42->id
        ]);

        Response::create([
            'name' => "Existe un sistema y políticas de evaluación de desempeño definido por escrito y se aplica anualmente. Los resultados de las evaluaciones son dados a conocer al personal en tiempo. Los resultados son tomados en cuenta para  el crecimiento del personal. El sistema de evaluación está relacionado de forma directa con el sistema de retroalimentación y capacitación.",
            'number' => 3,
            'id_question' => $question42->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question42->id
        ]);

        Response::create([
            'name' => "El personal no cuenta con capacitación acorde a su función (Dirección General, Procuración de Fondos, Operación, según su rama).",
            'number' => 1,
            'id_question' => $question43->id
        ]);

        Response::create([
            'name' => "El personal recibe capacitación de vez en cuando de acuerdo a su puesto y a las áreas de oportunidad para desempeñar mejor su trabajo.",
            'number' => 2,
            'id_question' => $question43->id
        ]);

        Response::create([
            'name' => "Existen políticas para la capacitación del personal planeadas anualmente y por área. Todo el personal mínimo recibe 1 capacitación una vez al año. Entre el 90 y 100% del personal indicó que ha tomado capacitación. El personal recibe capacitación en las áreas de oportunidad detectadas a través de las evaluaciones de desempeño.",
            'number' => 3,
            'id_question' => $question43->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question43->id
        ]);

        Response::create([
            'name' => "La Organización no cuenta con voluntarios o cuenta con voluntarios esporádicamente o para ciertos eventos. No hay un listado formal y archivado.",
            'number' => 1,
            'id_question' => $question44->id
        ]);

        Response::create([
            'name' => "Cuentan con voluntarios pero no están organizados, por lo que no forman un grupo que proporcione mucha ayuda o están de manera esporádica. Algunos conocen la misión y visión de la organización y no reflejan sentido compromiso serio. Cuentan con un grupo de voluntarios que hacen 'de todo' en la organización.",
            'number' => 2,
            'id_question' => $question44->id
        ]);

        Response::create([
            'name' => "Los voluntarios forman un grupo capaz, proporcionando experiencia, habilidades y conocimientos. Conocen la misión y visión de la organización y reflejan lealtad y compromiso con las mismas. Participan en todos o la mayor parte de los equipos de trabajo.  Se integran fácilmente al personal de trabajo y toman roles prioritarios sin supervisión del personal. Son bien coordinados y dirigidos, contribuyendo al éxito de la organización.",
            'number' => 3,
            'id_question' => $question44->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question44->id
        ]);

        Response::create([
            'name' => "La Organización no cuenta con la infraestructura necesaria para operar. Las instalaciones son insuficientes o no se encuentran en condiciones adecuadas para atender a los beneficiarios.",
            'number' => 1,
            'id_question' => $question45->id
        ]);

        Response::create([
            'name' => "La organización cuenta con instalaciones suficientes y adecuadas para la atención que ofrecen a sus beneficiarios. Se brinda mantenimiento por lo menos, una vez al mes a la infraestructura.",
            'number' => 2,
            'id_question' => $question45->id
        ]);

        Response::create([
            'name' => "La organización cuenta con instalaciones: suficientes. adecuadas y de calidad. Cuenta con todos los permisos vigentes (Protección Civil, Secretaria de Salud, IMSS, DIF, etc. Se brinda mantenimiento constante asegurando la calidad y funcionalidad de la infraestructura.",
            'number' => 3,
            'id_question' => $question45->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question45->id
        ]);

        Response::create([
            'name' => "La organización no cuenta con los insumos, herramientas y equipo necesario para llevar a cabo su trabajo. El equipo de computo de la organización es limitado así como sus programas y aplicaciones.",
            'number' => 1,
            'id_question' => $question46->id
        ]);

        Response::create([
            'name' => "La organización  tiene herramientas, equipo e insumos. Cuenta con equipos de computo en mal estado o desactualizados. Sólo algunas áreas cuentan con internet. El espacio de trabajo no es el adecuado. Las cuentas de correo electrónico no son institucionales. Sólo se cuenta con una dirección de correo para contacto. Solamente un área cuenta con equipo de computo.",
            'number' => 2,
            'id_question' => $question46->id
        ]);

        Response::create([
            'name' => "La organización cuenta con herramientas, equipo e insumos suficientes  y de  calidad, para la operación de los programas. Se da mantenimiento y renovación constante. Cuentan con Wi-Fi en todas las áreas de trabajo. El personal clave cuenta con equipo de computo y acceso a la conectividad en sus distintas opciones. Existen cuentas de correo institucionales. Existen sistemas integrados entre las áreas clave, para la administración de clientes, donantes, personal, voluntarios, programas, beneficiarios e información financiera, utilizados por el personal.",
            'number' => 3,
            'id_question' => $question46->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question46->id
        ]);

        Response::create([
            'name' => "No cuenta con Representante Legal o éste no participa de manera activa en la organización. El representante legal no está al tanto de la situación legal de la organización. El represnetante Legal sólo es contactado para firmas oficiales.",
            'number' => 1,
            'id_question' => $question47->id
        ]);

        Response::create([
            'name' => "Las personas adecuadas cuentan con los poderes necesarios y éstos son actualizados y revocados cuando es necesario.",
            'number' => 2,
            'id_question' => $question47->id
        ]);

        Response::create([
            'name' => "Las personas adecuadas cuentan con los poderes necesarios y éstos son actualizados y revocados cuando es necesario. Se cuenta con las actas de asamblea protocolizadas y de ser necesario se pueden realizar cambios de integrantes o estatutos. Se lleva un libro de asambleas. La persona apoderada es quien firma convenios y contratos.",
            'number' => 3,
            'id_question' => $question47->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question47->id
        ]);

        Response::create([
            'name' => "No cuenta con los permisos de ser la donataria autorizada o está en riesgo de perderla.",
            'number' => 1,
            'id_question' => $question48->id
        ]);

        Response::create([
            'name' => "La institución es donataria autorizada nacional, y ha estado en situaciones de perder la donataría.",
            'number' => 2,
            'id_question' => $question48->id
        ]);

        Response::create([
            'name' => "La institución es donataria autorizada nacional. La institución es donataria autorizada Internacional y ha recibido donativos internacionales. No le ha sido revocada esta calidad en los últimos 3 años.",
            'number' => 3,
            'id_question' => $question48->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question48->id
        ]);

        Response::create([
            'name' => "La institución no realiza ningún tipo de cumplimiento en sus obligaciones. La Institución desconoce sus obligaciones como organización sin fin de lucro.",
            'number' => 1,
            'id_question' => $question49->id
        ]);

        Response::create([
            'name' => "La institución sólo está al corriente con algunas obligaciones.",
            'number' => 2,
            'id_question' => $question49->id
        ]);

        Response::create([
            'name' => "La institución emite aviso de continuidad de actividades ante SHCP. Cuenta con estados financieros auditados. La institución realiza el informe transparencia ante el SAT. Cuenta con la actualización de Plan de Proteccion Civil. Posse otras obligaciones derivadas de sus labores específicas.",
            'number' => 3,
            'id_question' => $question49->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question49->id
        ]);

        Response::create([
            'name' => "No hay infraestrutura legal",
            'number' => 1,
            'id_question' => $question50->id
        ]);

        Response::create([
            'name' => "Cuentan con infraestrutura legal básica. Administración de riesgos legales básica y limitada. Existen instrumentos legales pero no cubren todas las necesidades. (contratos laborales, de presentación de servicios etc.)",
            'number' => 2,
            'id_question' => $question50->id
        ]);

        Response::create([
            'name' => "Infraestructura legal bien desarrollada, eficiente y efectiva. Continua administración de riesgos legales y ajustes de coberturas. Existen instrumentos legales que cubren todas sus necesidades. Procedimientos de revisión y aprobación de instrumentos. IMPI",
            'number' => 3,
            'id_question' => $question50->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question50->id
        ]);

        Response::create([
            'name' => "La Organización no cuenta con un diagnóstico para determinar soluciones a la problemática que se atiende. Falta análisis e investigación sobre la problemática que se atiende",
            'number' => 1,
            'id_question' => $question51->id
        ]);

        Response::create([
            'name' => "No se cuenta con un diagnóstico, pero la organización muestra un claro conocimiento de los antecedentes de la comunidad a atender. Entre los antecedentes se conoce: Información general sobre población obejtivo,  Problemática de población objetivo, Características de la comunidad,  Zona geográfica,  Zona de incidencia.",
            'number' => 2,
            'id_question' => $question51->id
        ]);

        Response::create([
            'name' => "Se cuenta con un diagnóstico previo al diseño o ajustes de programas. El diagnóstico Incluye: Población obejtivo definida. Problemática de población objetivo. Características de la comunidad. Análisis de la zona geográfica. Delimita zona de incidencia. Contiene información sociodemográfica. Estudio de campo. Monitoreo del entorno.  Basado en metodología. Se realizaron comparaciones con modelos existentes.",
            'number' => 3,
            'id_question' => $question51->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question51->id
        ]);

        Response::create([
            'name' => "No hay programas institucionales o los que hay no tienen relación con  la problemática que la organización quiere resolver. Los programas o acciones de la organización se duplican, son incongruentes entre sí y no están integrados ni alineados a la misión.",
            'number' => 1,
            'id_question' => $question52->id
        ]);

        Response::create([
            'name' => "Responde a necesidades reales de los beneficiarios aunque la forma no es innovadora. Su modelo esta desactualizado y no estan apegados a la realidad actual de problemática y las necesidades de los beneficiarios.",
            'number' => 2,
            'id_question' => $question52->id
        ]);

        Response::create([
            'name' => "Utiliza como base el diagnóstico. Responde a necesidades reales de los beneficiarios de forma innovadora, eficiente y efectiva.  Contempla su evaluación. Actualización constante y sitemática. Los programas están claramente alineados al cumplimiento de la misión. No hay duplicidad de acciones entre los distintos programas. Forman parte de un modelo integral.",
            'number' => 3,
            'id_question' => $question52->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question52->id
        ]);

        Response::create([
            'name' => "La Organización no cuenta con Planeación Operativa (anual, basada en la planeación estratégica). Opera al día y conforme se vayan dando las cosas.",
            'number' => 1,
            'id_question' => $question53->id
        ]);

        Response::create([
            'name' => "Cuentan con planeación operativa a corto plazo. No se contemplan todas las areas. Los roles del equipo no estan definidos. Son inefiecientes en los recursos",
            'number' => 2,
            'id_question' => $question53->id
        ]);

        Response::create([
            'name' => "De forma anual, trimestral o mensual con revisiones programadas y periódicas. Es congruente con la planeación estratégica. Definida por programas. Obejtivos y metas por cada programa. Existe métrica. Se definen responsabilidades claramente. Contempla la optimización de recursos.",
            'number' => 3,
            'id_question' => $question53->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question53->id
        ]);

        Response::create([
            'name' => "No existen políticas de operación.",
            'number' => 1,
            'id_question' => $question54->id
        ]);

        Response::create([
            'name' => "Cuentan con políticas de operación entendidas por el personal y la siguen. Cuentan con políticas de operación por escrito más no todo el equipo no las sigue. Existen políticas y no estan actualizadas.",
            'number' => 2,
            'id_question' => $question54->id
        ]);

        Response::create([
            'name' => "Se encuentran de forma clara y definidas por escrito. Todo el personal las conoce. Incluye: Perfil de beneficiarios, procedimientos de ingreso, egreso, seguimiento y canalización.",
            'number' => 3,
            'id_question' => $question54->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question54->id
        ]);

        Response::create([
            'name' => "No se cuenta siquiera con el mínimo del personal necesario para operar ó Menos del 20% de los beneficiarios perciben buena calidad en la atención del personal.",
            'number' => 1,
            'id_question' => $question55->id
        ]);

        Response::create([
            'name' => "Cuenta con el personal mínimo para operar. Entre el 20% y 49% de los beneficiarios perciben buena calidad en la atención del personal.",
            'number' => 2,
            'id_question' => $question55->id
        ]);

        Response::create([
            'name' => "El personal operativo es suficiente. Cuenta con el perfil adecuado. Distribución de funciones y personal adecuados. Entre el 90% y 100% de los beneficiarios perciben buena calidad en la atención del personal. Gestión profesional del voluntariado.",
            'number' => 3,
            'id_question' => $question55->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question55->id
        ]);

        Response::create([
            'name' => "Los programas ejecutados no tienen relación con los planeados.  Menos del 20% de los beneficiarios perciben los programas como útiles y de buena calidad. No se cuenta con evaluaciones de los beneficiarios para conocer la calidad del servicio ofrecido.",
            'number' => 1,
            'id_question' => $question56->id
        ]);

        Response::create([
            'name' => "La ejecución se apega de manera parcial al diseño y planeación de los programas. Entre el 50% y 69% de los beneficiarios perciben los programas como útiles y de buena calidad.",
            'number' => 2,
            'id_question' => $question56->id
        ]);

        Response::create([
            'name' => "La ejecución es apegada al diseño y planeación de los programas. Entre el 90% y 100% de los beneficiarios perciben los programas como útiles y de buena calidad.",
            'number' => 3,
            'id_question' => $question56->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question56->id
        ]);

        Response::create([
            'name' => "No hay registro de actividades operativas.",
            'number' => 1,
            'id_question' => $question57->id
        ]);

        Response::create([
            'name' => "Existen al menos algún tipo de registro que sustente la operación (fotos, videos, listas de asistencia). Cuenta con expediente de los beneficiarios, pero no están actualizados, no se tiene de todos los beneficiarios o están desorganizados.",
            'number' => 2,
            'id_question' => $question57->id
        ]);

        Response::create([
            'name' => "Existen diversos registros que sustentan la operación (fotos, videos, listas de asistencia). Se realizan de manera sistemática. Cuenta con expediente actualizado de cada uno de los beneficiarios. Se integra la información de los distintos programas y acciones.",
            'number' => 3,
            'id_question' => $question57->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question57->id
        ]);

        Response::create([
            'name' => "No existe una estrategia de comunicación con los beneficiarios para retroalimentación o evaluación de los programas / servicios ofrecidos",
            'number' => 1,
            'id_question' => $question58->id
        ]);

        Response::create([
            'name' => "Aunque la organización tiene una estrategia para comunicarse con sus beneficiarios y comunidades atendidas, no hay evidencia de su implementación. El personal muestra  algunos elementos institucionales en la interacción con los beneficiarios, pero no se toman acciones de los resultados.",
            'number' => 2,
            'id_question' => $question58->id
        ]);

        Response::create([
            'name' => "La organización cuenta con objetivos y estrategias específicos para comunicarse con sus beneficiarios y comunidades atendidas y hay evidencia de su aplicación. Se cuenta con políticas por escrito sobre la comunicación con beneficiarios. El personal muestra diversos elementos institucionales en la interacción con los beneficiarios.",
            'number' => 32,
            'id_question' => $question58->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question58->id
        ]);

        Response::create([
            'name' => "La Organización no ha logrado consolidar alianzas para optimizar o mejorar su operación y los servicios que ofrece.  ",
            'number' => 1,
            'id_question' => $question59->id
        ]);

        Response::create([
            'name' => "La organización establece alianzas estratégicas aunque no son suficientes, son esporádicas y no son de largo plazo. Las alianzas están limitadas a un sólo sector y no se ha logrado mejorar la atención a los beneficiarios",
            'number' => 2,
            'id_question' => $question59->id
        ]);

        Response::create([
            'name' => "La organización establece alianzas estratégicas formales con el fin de optimizar la operación. Las alianzas se dan con diferentes sectores. Son planeadas y en congruencia con los programas.",
            'number' => 3,
            'id_question' => $question59->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question59->id
        ]);

        Response::create([
            'name' => "La Organización no realiza análisis de la eficiencia de sus programas.",
            'number' => 1,
            'id_question' => $question60->id
        ]);

        Response::create([
            'name' => "Se llevan a cabo comparaciones y revisiones informales del Modelo pero no existe ninguna acción como consecuencia.",
            'number' => 2,
            'id_question' => $question60->id
        ]);

        Response::create([
            'name' => "Se llevan a cabo comparaciones de manera integral y continua del Modelo. Comparaciones internas utilizadas por la mayoría del personal para definir metas y actividades diarias. Con base en las comparaciones realizadas se llega a conclusiones para mejora de los programas y/o servicios.",
            'number' => 3,
            'id_question' => $question60->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question60->id
        ]);

        Response::create([
            'name' => "Los programas  no son evaluados",
            'number' => 1,
            'id_question' => $question61->id
        ]);

        Response::create([
            'name' => "Los programas cuentan con algunos indicadores (desempeño o impacto) que esporádicamente se revisan. No se cuenta con el 100% de herramientas necesarias  para realizar las evluaciones. Se tiene la intención de implementar la evaluación, pero no se ha llevado a cabo.",
            'number' => 2,
            'id_question' => $question61->id
        ]);

        Response::create([
            'name' => "Los programas cuentan con indicadores bien desarrollados e integrados (ejemplo balance scorecard). Los indicadores  son utilizados para medir el rendimiento comparativamente con lo planeado. Se realizan de manera continua y sistemática. Se evalúa desde diversas perspectivas para medir el cumplimiento de sus metas y objetivos (tiempos, formas, cantidades y límites).",
            'number' => 3,
            'id_question' => $question61->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question61->id
        ]);

        Response::create([
            'name' => "Nunca han realizado ajustes en los Programas",
            'number' => 1,
            'id_question' => $question62->id
        ]);

        Response::create([
            'name' => "La organización ha realizado algún ajuste en su modelo o en sus programas pero como consecuencia de resultados negativos, no como proceso de mejora.",
            'number' => 2,
            'id_question' => $question62->id
        ]);

        Response::create([
            'name' => "La organización realiza ajustes y mejoras de forma sistémica a los programas operantes. Utilizan la información de las comparaciones de forma integral como parte de una cultura de mejores prácticas. Utlizan los datos generados a través de las evaluaciones de desmpeño e impacto social.",
            'number' => 3,
            'id_question' => $question62->id
        ]);

        Response::create([
            'name' => "No Aplica",
            'number' => 0,
            'id_question' => $question62->id
        ]);
    }
}
