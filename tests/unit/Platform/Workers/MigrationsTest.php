<?php

declare(strict_types=1);

namespace Tests\Unit\Platform\Workers;

use PHPUnit\Framework\TestCase;

final class MigrationsTest extends TestCase
{
    public function testDataExportUserLookupUsesStoredUserId(): void
    {
        $source = \file_get_contents(__DIR__ . '/../../../../src/Appwrite/Platform/Workers/Migrations.php');

        $this->assertIsString($source);
        $this->assertStringContainsString(
            <<<'PHP'
        $userId = $options['userId'] ?? '';
PHP,
            $source
        );
        $this->assertStringContainsString(
            <<<'PHP'
            : $this->dbForPlatform->getDocument('users', $userId);
PHP,
            $source
        );
        $this->assertStringNotContainsString(
            <<<'PHP'
        $user = $this->dbForProject->findOne('users', [
            Query::equal('$sequence', [$userInternalId])
        ]);
PHP,
            $source
        );
    }

    public function testDataExportRoutesStoreUserId(): void
    {
        $sources = [
            \file_get_contents(__DIR__ . '/../../../../src/Appwrite/Platform/Modules/Migrations/Http/Migrations/CSV/Exports/Create.php'),
            \file_get_contents(__DIR__ . '/../../../../src/Appwrite/Platform/Modules/Migrations/Http/Migrations/JSON/Exports/Create.php'),
        ];

        foreach ($sources as $source) {
            $this->assertIsString($source);
            $this->assertStringContainsString(
                <<<'PHP'
                'userId' => $user->getId(),
                'userInternalId' => $user->getSequence(),
PHP,
                $source
            );
        }
    }
}
