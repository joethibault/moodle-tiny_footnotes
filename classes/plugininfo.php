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
 * Tiny Footnotes plugin info.
 *
 * @package    tiny_footnotes
 * @copyright  2026 Cursive Technology <info@cursivetechnology.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace tiny_footnotes;

use context;
use editor_tiny\editor;
use editor_tiny\plugin;
use editor_tiny\plugin_with_buttons;
use editor_tiny\plugin_with_menuitems;

/**
 * Registers the toolbar button and Insert-menu item for footnotes.
 */
class plugininfo extends plugin implements plugin_with_buttons, plugin_with_menuitems {
    /**
     * Whether the user may insert footnotes in this context.
     *
     * Moodle 5.0 and later check this capability in the parent class. Moodle 4.5 does not, so it is checked here.
     *
     * @param context $context The context that the editor is used within
     * @param array $options The options passed in when requesting the editor
     * @param array $fpoptions The filepicker options passed in when requesting the editor
     * @param editor|null $editor The editor instance in which the plugin is initialised
     * @return bool
     */
    public static function is_enabled(
        context $context,
        array $options,
        array $fpoptions,
        ?editor $editor = null
    ): bool {
        return has_capability('tiny/footnotes:use', $context);
    }

    /**
     * Returns the toolbar button identifiers contributed by this plugin.
     *
     * @return string[] Button identifiers in <frankenstyle>/<name> form.
     */
    public static function get_available_buttons(): array {
        return [
            'tiny_footnotes/footnote',
        ];
    }

    /**
     * Returns the menu item identifiers contributed by this plugin.
     *
     * @return string[] Menu item identifiers in <frankenstyle>/<name> form.
     */
    public static function get_available_menuitems(): array {
        return [
            'tiny_footnotes/footnote',
        ];
    }
}
