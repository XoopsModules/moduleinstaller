<?php declare(strict_types=1);

/*
 You may not change or alter any portion of this comment or credits
 of supporting developers from this source code or any supporting source code
 which is considered copyrighted (c) material of the original comment or credit authors.
*/

/**
 * @copyright 2000-2026 XOOPS Project (https://xoops.org)
 * @license   GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author    Michael Beck (mamba)
 */

/**
 * ModuleTools check for ModuleInstaller.
 *
 * Thin guard that also works without the library. Version-check and message logic live in
 * {@see \Xoops\ModuleTools\Module\ConsumerRuntime}.
 *
 */

use Xoops\ModuleTools\Module\ConsumerRuntime;

if (! \function_exists('moduleinstaller_moduletools_dependency_error')) {
    /**
     * @return string Empty when ModuleTools is ready; human-readable error otherwise
     */
    function moduleinstaller_moduletools_dependency_error(): string
    {
        if (! \class_exists(ConsumerRuntime::class)) {
            $error = 'The XOOPS ModuleTools library is missing. Repair or update XOOPS (2.7.5 or later has it).';
        } else {
            // API 1.0.0 + version 1.2.0 (Configurator::forModule, Module\Installer, ModuleContext)
            $error = ConsumerRuntime::dependencyError('1.0.0', '1.2.0');
        }

        return $error;
    }
}
