<?php

$finder = PhpCsFixer\Finder::create()
    ->in([
        __DIR__ . '/app',
        __DIR__ . '/config',
        __DIR__ . '/routes',
        __DIR__ . '/database',
        __DIR__ . '/tests',
    ])
    ->name('*.php')
    ->notName('*.blade.php')
    ->ignoreDotFiles(true)
    ->ignoreVCS(true);

return (new PhpCsFixer\Config())
    ->setRules([
        '@PSR12' => true,                       // PSR-12 coding standard
        'array_syntax' => ['syntax' => 'short'], // Use short array syntax []
        'ordered_imports' => true,               // Order imports alphabetically
        'no_unused_imports' => true,             // Remove unused imports
        'single_quote' => true,                  // Enforce single quotes
        'concat_space' => ['spacing' => 'one'],  // Ensure proper spacing around concatenation operator
    ])
    ->setFinder($finder);
