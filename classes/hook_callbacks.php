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

/**
 * Hook callbacks for the tiny_footnotes plugin.
 *
 * @package    tiny_footnotes
 * @copyright  2026 Cursive Technology <info@cursivetechnology.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace tiny_footnotes;

use core\hook\output\before_footer_html_generation;

/**
 * Hook callbacks.
 */
class hook_callbacks {
    /**
     * Load the script that keeps footnote links working in displayed content.
     *
     * Moodle removes id attributes when it cleans text, so the links have no target in the page.
     *
     * @param before_footer_html_generation $hook
     */
    public static function before_footer_html_generation(before_footer_html_generation $hook): void {
        if (during_initial_install()) {
            return;
        }

        $hook->renderer->get_page()->requires->js_call_amd('tiny_footnotes/display', 'init');
    }
}
