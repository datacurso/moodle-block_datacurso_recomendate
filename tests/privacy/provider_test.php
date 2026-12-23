<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

namespace block_datacurso_recomendate\privacy;

/**
 * Tests for the privacy declaration of the recommended courses block.
 *
 * @package     block_datacurso_recomendate
 * @category    test
 * @copyright   2026 Datacurso
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers      \block_datacurso_recomendate\privacy\provider
 */
final class provider_test extends \advanced_testcase {
    /**
     * The declaration names the browser storage key, both values and the ratings read.
     */
    public function test_reason_declares_browser_storage_and_ratings_read(): void {
        $reason = get_string(provider::get_reason(), 'block_datacurso_recomendate');

        $this->assertStringContainsString('datacurso_recs_viewmode', $reason);
        $this->assertStringContainsString('cards', $reason);
        $this->assertStringContainsString('list', $reason);
        $this->assertStringContainsString('local_datacurso_ratings', $reason);
    }
}
