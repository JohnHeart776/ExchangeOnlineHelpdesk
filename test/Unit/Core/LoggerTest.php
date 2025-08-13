<?php

namespace Test\Unit\Core;

use PHPUnit\Framework\TestCase;

/**
 * Unit tests for Logger class
 */
class LoggerTest extends TestCase
{
    /**
     * Ensure a custom log directory is used and the log file is created/written.
     * @runInSeparateProcess
     */
    public function testGetInstanceCreatesLogFileInCustomDirectory(): void
    {
        $logDir = $this->createTempDir();

        $logger = \Logger::getInstance($logDir, 14);
        $logger->log('Hello from Logger');

        $logFile = $logger->getLogFilePath();
        $this->assertFileExists($logFile);
        $this->assertSame(realpath($logDir), realpath(dirname($logFile)));

        $content = file_get_contents($logFile);
        $this->assertIsString($content);
        $this->assertStringContainsString('Hello from Logger', $content);

        $this->removeDir($logDir);
    }

    /**
     * When screen output is enabled, logged messages should be echoed.
     * @runInSeparateProcess
     */
    public function testEnableScreenOutputPrintsToOutput(): void
    {
        $logDir = $this->createTempDir();
        $logger = \Logger::getInstance($logDir, 14);
        $logger->enableScreenOutput();

        $this->expectOutputRegex('/Hello Screen/');
        $logger->log('Hello Screen');

        $this->removeDir($logDir);
    }

    /**
     * Debug logging should include the title and structured representation of data.
     * @runInSeparateProcess
     */
    public function testDebugWritesStructuredData(): void
    {
        $logDir = $this->createTempDir();
        $logger = \Logger::getInstance($logDir, 14);

        $logger->debug('Dump', ['a' => 1, 'nested' => ['b' => 2]]);

        $content = file_get_contents($logger->getLogFilePath());
        $this->assertIsString($content);
        $this->assertStringContainsString('Dump:', $content);
        $this->assertStringContainsString('Array', $content);
        $this->assertStringContainsString('[a] => 1', $content);
        $this->assertStringContainsString('[nested]', $content);

        $this->removeDir($logDir);
    }

    /**
     * Old logs beyond the retention threshold should be removed on initialization.
     * @runInSeparateProcess
     */
    public function testCleanupOldLogsRemovesExpiredFiles(): void
    {
        $logDir = $this->createTempDir();

        // Prepare files simulating old and recent logs
        $oldLog = $logDir . DIRECTORY_SEPARATOR . 'log_20000101.log';
        $recentLog = $logDir . DIRECTORY_SEPARATOR . 'log_20991231.log';
        file_put_contents($oldLog, 'old');
        file_put_contents($recentLog, 'recent');

        // Make sure modified times reflect old vs. recent
        $now = time();
        touch($oldLog, $now - 3 * 86400);   // 3 days ago
        touch($recentLog, $now - 3600);     // 1 hour ago

        // Retention 1 day -> old should be deleted, recent should remain
        \Logger::getInstance($logDir, 1);

        $this->assertFileDoesNotExist($oldLog);
        $this->assertFileExists($recentLog);

        $this->removeDir($logDir);
    }

    private function createTempDir(): string
    {
        $base = sys_get_temp_dir();
        $dir = $base . DIRECTORY_SEPARATOR . 'eoh_logger_test_' . uniqid('', true);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        return $dir;
    }

    private function removeDir(string $dir): void
    {
        if (!is_dir($dir)) {
            return;
        }
        $items = scandir($dir);
        foreach ($items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }
            $path = $dir . DIRECTORY_SEPARATOR . $item;
            if (is_dir($path)) {
                $this->removeDir($path);
            } else {
                @unlink($path);
            }
        }
        @rmdir($dir);
    }
}
