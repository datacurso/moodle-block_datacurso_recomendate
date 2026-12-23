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
 * Strings for component 'block_datacurso_recomendate', language 'fr'
 *
 * @package    block_datacurso_recomendate
 * @category   string
 * @copyright  2025 Industria Elearning <info@industriaelearning.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();
$string['blocktitle'] = 'Cours selon vos préférences';
$string['datacurso_recomendate:addinstance'] = 'Ajouter un nouveau bloc de cours recommandés';
$string['datacurso_recomendate:myaddinstance'] = 'Ajouter un nouveau bloc de cours recommandés au tableau de bord';
$string['norecs'] = 'Aucun cours recommandé n’est disponible pour le moment.';
$string['pluginname'] = 'Cours recommandés';
$string['poweredbydatacurso'] = 'Propulsé par';
$string['preference'] = 'Préférence par catégorie : {$a}%';
$string['privacy:metadata'] = 'Le plugin block_datacurso_recomendate ne stocke aucune donnée personnelle sur le serveur Moodle et n\'envoie aucune donnée à un service externe. Pour calculer les cours suggérés, il lit, dans Moodle, les évaluations que l\'utilisateur a données dans Ranking Activities AI (local_datacurso_ratings), où elles sont déclarées. La seule valeur conservée par le bloc est la vue choisie par l\'utilisateur, enregistrée uniquement dans le navigateur (stockage local, clé datacurso_recs_viewmode, valeur cards ou list) ; elle n\'est jamais envoyée à Moodle et reste jusqu\'à ce que l\'utilisateur efface les données du navigateur.';
$string['recserror'] = 'Les cours recommandés n’ont pas pu être chargés. Veuillez réessayer plus tard.';
$string['satisfaction'] = 'Satisfaction globale : {$a}%';
$string['score'] = 'Score : {$a}';
$string['view_cards'] = 'Vue en cartes';
$string['view_list'] = 'Vue en liste';
