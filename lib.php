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
//

/**
 * Theme library functions for theme_moon.
 *
 * @package   theme_moon
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// phpcs:ignore moodle.Files.MoodleInternal.MoodleInternalNotNeeded
defined('MOODLE_INTERNAL') || die();

use local_moon\library\features;
use local_moon\library\helper\media;
use local_moon\library\helper\scss;

/**
 * Page initialisation (Moodle calls theme_moon_page_init for every page).
 *
 * The shared behaviour comes from the Moon Kit page features: Boost loader, admin layout for management
 * pages, Edit mode switch in the header, user menu email, primary menu fixes, light/dark switch in the
 * mobile menu, blog page size, blog entry page and event detail menu. Guests keep Moodle's "Log in"
 * label, so the "signin_label" feature is not used.
 *
 * @param moodle_page $page
 */
function theme_moon_page_init(moodle_page $page) {
    features::page_init($page, array_diff(features::ALL, [features::SIGNIN_LABEL]));
}

/**
 * Returns the SCSS content used by the moon theme.
 *
 * Moon variables (light values), the theme's design tokens, the Moon styles, the utilities for the running
 * Moodle branch and the Moon Kit come from local_moon; the theme only adds its own styles.
 *
 * @param theme_config $theme
 * @return string
 */
function theme_moon_get_main_scss_content($theme) {
    global $CFG;

    $tokens = file_get_contents($CFG->dirroot . '/theme/moon/scss/_tokens.scss');
    $content = scss::get_main_scss($theme, $tokens);
    $content .= file_get_contents($CFG->dirroot . '/theme/moon/scss/style.scss');

    return $content;
}

/**
 * Theme Moon component file.
 * Serve the files from the theme file areas.
 *
 * @param stdClass $course
 * @param stdClass $cm
 * @param context  $context
 * @param string   $filearea
 * @param array    $args
 * @param bool     $forcedownload
 * @param array    $options
 * @return bool
 */
function theme_moon_pluginfile($course, $cm, $context, $filearea, $args, $forcedownload, array $options = []) {
    media::plugin_file('theme_moon', $context, $filearea, $args, $forcedownload, $options);
    return true;
}
