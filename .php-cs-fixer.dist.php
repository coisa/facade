<?php

declare(strict_types=1);

/**
 * This file is part of coisa/facade.
 *
 * This source file is subject to the license that is bundled
 * with this source code in the file LICENSE.
 *
 * @link      https://github.com/coisa/facade
 * @copyright Copyright (c) 2022-2026 Felipe Sayão Lobato Abreu <github@mentor.dev.br>
 * @license   https://opensource.org/licenses/MIT MIT License
 */

use CoiSA\PhpCsFixer\PhpCsFixer;

$paths = [
    __FILE__,
    __DIR__,
];

$header = file_get_contents(__DIR__ . '/.docheader');

return PhpCsFixer::create($paths, $header, [
    'global_namespace_import' => [
        'import_classes'   => true,
        'import_constants' => false,
        'import_functions' => true,
    ],
    'native_function_invocation' => [
        'include' => ['@compiler_optimized'],
        'scope'   => 'namespaced',
        'strict'  => true,
        // Preserve namespace fallback in Facade::mock() when formatting errors.
        'exclude' => ['sprintf'],
    ],
    'psr_autoloading' => ['dir' => __DIR__ . '/src'],
]);
