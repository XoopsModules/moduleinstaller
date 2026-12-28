<?php declare(strict_types=1);

/**
 * ModuleInstaller bootstrap.
 *
 * Registers the namespace of the module and loads the check for ModuleTools.
 *
 * @copyright 2000-2026 XOOPS Project (https://xoops.org)
 * @license   https://www.gnu.org/licenses/gpl-2.0.html GNU General Public License (GPL)
 */

require_once __DIR__ . '/preloads/autoloader.php';

require_once __DIR__ . '/include/moduletools_dependency.php';
