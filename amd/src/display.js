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
 * Tiny Footnotes - keep footnote links working in displayed content.
 *
 * Moodle removes id attributes when it cleans text, which leaves the links between a reference and its note
 * without a target. The links themselves survive, so the target can be found from the link that points back.
 *
 * @module      tiny_footnotes/display
 * @copyright   2026 Cursive Technology <info@cursivetechnology.com>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {cls} from './common';

let initialised = false;

/**
 * Find the closest element matching a selector, searching outwards from a starting element.
 *
 * The same text can appear more than once in a page, so the nearest match is the right one.
 *
 * @param {Element} start
 * @param {string} selector
 * @returns {Element|null}
 */
const findNearest = (start, selector) => {
    for (let scope = start.parentElement; scope; scope = scope.parentElement) {
        const match = scope.querySelector(selector);
        if (match) {
            return match;
        }
    }
    return null;
};

/**
 * Add the missing target of a footnote link, so that the browser can follow the link.
 *
 * This adds an anchor instead of setting the id of the target, because YUI gives elements an id of its own.
 *
 * @param {Element} link
 */
const restoreTarget = (link) => {
    const [, prefix, id] = (link.getAttribute('href') ?? '').match(/^#(fn|fnref)-(.+)$/) ?? [];
    if (!id || document.getElementById(`${prefix}-${id}`)) {
        return;
    }

    const target = prefix === 'fn'
        ? findNearest(link, `a.${cls.back}[href="#fnref-${CSS.escape(id)}"]`)?.closest('li')
        : findNearest(link, `sup.${cls.ref} a[href="#fn-${CSS.escape(id)}"]`)?.closest('sup');
    if (target) {
        const anchor = document.createElement('span');
        anchor.id = `${prefix}-${id}`;
        target.prepend(anchor);
    }
};

/**
 * Listen for clicks on footnote links, including those in content added to the page later.
 */
export const init = () => {
    if (initialised) {
        return;
    }
    initialised = true;

    document.addEventListener('click', (e) => {
        const link = e.target.closest?.(`sup.${cls.ref} a, a.${cls.back}`);
        if (link) {
            restoreTarget(link);
        }
    });
};
