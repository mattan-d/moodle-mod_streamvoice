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
 * Event observer for mod_streamvoice.
 *
 * The callback lives in an autoloaded class so Moodle can run it when any
 * activity is created, including in a course that has no Stream Voice activity.
 *
 * @package   mod_streamvoice
 * @copyright 2026 CentricApp LTD, Dev Team (dev@centricapp.co)
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_streamvoice;

/**
 * Course module events.
 */
class observer {

    /**
     * Push a new Stream Voice activity to Stream once its final name exists.
     *
     * @param \core\event\course_module_created $event
     */
    public static function course_module_created(\core\event\course_module_created $event): void {
        if (($event->other['modulename'] ?? '') !== 'streamvoice') {
            return;
        }
        global $CFG;
        require_once($CFG->dirroot . '/mod/streamvoice/lib.php');
        streamvoice_course_module_created($event);
    }
}
