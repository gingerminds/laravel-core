<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\TypeDeclaration\Rector\ClassMethod\AddReturnTypeDeclarationRector;
use Rector\TypeDeclaration\Rector\Property\TypedPropertyFromStrictConstructorRector;
use Rector\Set\ValueObject\SetList;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->sets([
        SetList::CODE_QUALITY,
        SetList::DEAD_CODE,
        // SetList::PHP_84 was removed in rector 2.9; same rules, by path.
        __DIR__ . '/vendor/rector/rector/config/set/php84.php',
    ]);

    $rectorConfig->rules([
        TypedPropertyFromStrictConstructorRector::class,
        AddReturnTypeDeclarationRector::class
    ]);

    $rectorConfig->paths([
        __DIR__ . '/src',
        __DIR__ . '/database',
        __DIR__ . '/routes',
    ]);

    $rectorConfig->skip([
        __DIR__ . '/vendor',
        __DIR__ . '/storage',
    ]);

    $rectorConfig->importNames();
    $rectorConfig->importShortClasses();
};
