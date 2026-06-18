<?php

declare(strict_types=1);

namespace Tests\Unit\Platform\Workers;

use PHPUnit\Framework\TestCase;

final class MigrationsTest extends TestCase
{
    public function testDataExportUserLookupUsesProjectDatabase(): void
    {
        $source = \file_get_contents(__DIR__ . '/../../../../src/Appwrite/Platform/Workers/Migrations.php');

        $this->assertIsString($source);
        $this->assertStringContainsString(
            <<<'PHP'
        $user = $this->dbForProject->findOne('users', [
            Query::equal('$sequence', [$userInternalId])
        ]);
PHP,
            $source
        );
        $this->assertStringNotContainsString(
            <<<'PHP'
        $user = $this->dbForPlatform->findOne('users', [
            Query::equal('$sequence', [$userInternalId])
        ]);
PHP,
            $source
        );
    }
}
