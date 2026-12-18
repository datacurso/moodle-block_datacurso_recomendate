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
 * Strings for component 'block_datacurso_recomendate', language 'ru'
 *
 * @package    block_datacurso_recomendate
 * @category   string
 * @copyright  2025 Industria Elearning <info@industriaelearning.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();
$string['blocktitle'] = 'Курсы по вашим предпочтениям';
$string['datacurso_recomendate:addinstance'] = 'Добавить новый блок рекомендуемых курсов';
$string['datacurso_recomendate:myaddinstance'] = 'Добавить новый блок рекомендуемых курсов на панель управления';
$string['norecs'] = 'В настоящее время нет доступных рекомендуемых курсов.';
$string['pluginname'] = 'Рекомендуемые курсы';
$string['poweredbydatacurso'] = 'Работает на';
$string['preference'] = 'Предпочтение по категории: {$a}%';
$string['privacy:metadata'] = 'Плагин block_datacurso_recomendate не хранит персональные данные на сервере Moodle и не отправляет данные во внешние сервисы. Для расчёта рекомендуемых курсов он читает внутри Moodle оценки, которые пользователь поставил в Ranking Activities AI (local_datacurso_ratings), где они и объявлены. Единственное значение, которое сохраняет блок, — выбранный пользователем вид, он хранится только в браузере (локальное хранилище, ключ datacurso_recs_viewmode, значение cards или list); оно никогда не отправляется в Moodle и остаётся, пока пользователь не очистит данные браузера.';
$string['recserror'] = 'Не удалось загрузить рекомендуемые курсы. Повторите попытку позже.';
$string['satisfaction'] = 'Общая удовлетворенность: {$a}%';
$string['score'] = 'Оценка: {$a}';
$string['view_cards'] = 'Просмотр карточками';
$string['view_list'] = 'Просмотр списком';
