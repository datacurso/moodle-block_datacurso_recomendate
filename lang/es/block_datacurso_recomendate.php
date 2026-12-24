<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Strings for component 'block_datacurso_recomendate', language 'es'
 *
 * @package    block_datacurso_recomendate
 * @category   string
 * @copyright  2025 Industria Elearning <info@industriaelearning.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();
$string['blocktitle'] = 'Cursos según tus preferencias';
$string['datacurso_recomendate:addinstance'] = 'Agregar un nuevo bloque de cursos recomendados';
$string['datacurso_recomendate:myaddinstance'] = 'Agregar un nuevo bloque de cursos recomendados al panel personal';
$string['norecs'] = 'No hay cursos recomendados disponibles en este momento.';
$string['pluginname'] = 'Cursos recomendados';
$string['poweredbydatacurso'] = 'Desarrollado por';
$string['preference'] = 'Preferencia por categoría: {$a}%';
$string['privacy:metadata'] = 'El plugin block_datacurso_recomendate no almacena ningún dato personal en el servidor de Moodle ni envía datos a ningún servicio externo. Para calcular los cursos sugeridos lee, dentro de Moodle, las valoraciones que el usuario dio en Ranking Activities AI (local_datacurso_ratings), donde están declaradas. El único valor que guarda el bloque es la vista elegida por el usuario, que se guarda solo en el navegador (almacenamiento local, clave datacurso_recs_viewmode, valor cards o list); nunca se envía a Moodle y permanece hasta que el usuario borre los datos del navegador.';
$string['recserror'] = 'No se pudieron cargar los cursos recomendados. Inténtelo de nuevo más tarde.';
$string['satisfaction'] = 'Satisfacción general: {$a}%';
$string['score'] = 'Puntuación: {$a}';
$string['view_cards'] = 'Vista en tarjetas';
$string['view_list'] = 'Vista en lista';
