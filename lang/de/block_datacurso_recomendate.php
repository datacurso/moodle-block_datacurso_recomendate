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
 * Strings for component 'block_datacurso_recomendate', language 'de'
 *
 * @package    block_datacurso_recomendate
 * @category   string
 * @copyright  2025 Industria Elearning <info@industriaelearning.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();
$string['blocktitle'] = 'Kurse basierend auf deinen Vorlieben';
$string['datacurso_recomendate:addinstance'] = 'Neuen Block mit empfohlenen Kursen hinzufügen';
$string['datacurso_recomendate:myaddinstance'] = 'Neuen Block mit empfohlenen Kursen zum Dashboard hinzufügen';
$string['norecs'] = 'Zurzeit sind keine empfohlenen Kurse verfügbar.';
$string['pluginname'] = 'Empfohlene Kurse';
$string['poweredbydatacurso'] = 'Bereitgestellt von';
$string['preference'] = 'Kategoriepräferenz: {$a}%';
$string['privacy:metadata'] = 'Das Plugin block_datacurso_recomendate speichert keine personenbezogenen Daten auf dem Moodle-Server und sendet keine Daten an einen externen Dienst. Zur Berechnung der empfohlenen Kurse liest es innerhalb von Moodle die Bewertungen, die der Nutzer in Ranking Activities AI (local_datacurso_ratings) abgegeben hat; dort sind sie deklariert. Der einzige Wert, den der Block behält, ist die vom Nutzer gewählte Ansicht, die nur im Browser gespeichert wird (lokaler Speicher, Schlüssel datacurso_recs_viewmode, Wert cards oder list); er wird nie an Moodle gesendet und bleibt bestehen, bis der Nutzer die Browserdaten löscht.';
$string['recserror'] = 'Die empfohlenen Kurse konnten nicht geladen werden. Bitte versuchen Sie es später erneut.';
$string['satisfaction'] = 'Gesamtzufriedenheit: {$a}%';
$string['score'] = 'Bewertung: {$a}';
$string['view_cards'] = 'Kartenansicht';
$string['view_list'] = 'Listenansicht';
