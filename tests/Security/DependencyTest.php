<?php

declare(strict_types=1);

namespace Tests\Security;

use Tests\TestCase;

class DependencyTest extends TestCase
{
    public function test_composer_audit_no_vulnerabilities_in_prod_deps(): void
    {
        // Arrange: Only check production dependencies
        $output = [];
        $returnCode = 0;
        exec('composer audit --format=json --no-dev 2>&1', $output, $returnCode);

        $auditResult = json_decode(implode("\n", $output), true);

        // Act & Assert: Should pass (exit code 0) for production dependencies
        $this->assertEquals(0, $returnCode,
            'Production dependencies have vulnerabilities: '.json_encode($auditResult));
    }

    public function test_no_abandoned_packages_in_prod(): void
    {
        // Arrange
        $output = [];
        exec('composer show --no-dev --format=json 2>&1', $output);

        $packages = json_decode(implode("\n", $output), true);

        // Act: `abandoned` is true or the name of the replacement package
        $abandoned = array_filter($packages['installed'] ?? [], fn (array $package) => ! empty($package['abandoned']));

        // Assert
        $this->assertNotEmpty($packages['installed'] ?? []);
        $this->assertSame([], array_column($abandoned, 'name'), 'Abandoned packages in production');
    }

    public function test_lock_file_integrity(): void
    {
        // Arrange: Verify composer.lock matches composer.json
        $output = [];
        $returnCode = 0;
        exec('composer validate --strict --no-check-all 2>&1', $output, $returnCode);

        // Assert
        $this->assertEquals(0, $returnCode,
            'Composer validation failed: '.implode("\n", $output));
    }
}
