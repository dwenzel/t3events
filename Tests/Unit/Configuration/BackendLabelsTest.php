<?php

declare(strict_types=1);

namespace DWenzel\T3events\Tests\Unit\Configuration;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * Labels of the plugins and FlexForms (locallang_be.xlf) and the page TSconfig
 * file included in ext_localconf.php exist.
 */
class BackendLabelsTest extends TestCase
{
    private const EXTENSION_PATH = __DIR__ . '/../../../';

    #[Test]
    public function referencedBackendLabelsExist(): void
    {
        $xliff = (string)file_get_contents(self::EXTENSION_PATH . 'Resources/Private/Language/locallang_be.xlf');
        $missing = [];
        foreach ($this->getConfigurationFiles() as $file) {
            preg_match_all(
                '#LLL:EXT:t3events/Resources/Private/Language/locallang_be\.xlf:([A-Za-z0-9_.]+)#',
                (string)file_get_contents($file),
                $matches
            );
            foreach ($matches[1] as $key) {
                if (!str_contains($xliff, 'id="' . $key . '"')) {
                    $missing[] = basename($file) . ': ' . $key;
                }
            }
        }

        self::assertSame([], $missing);
    }

    #[Test]
    public function includedPageTsConfigFileExists(): void
    {
        preg_match_all(
            '#FILE:EXT:t3events/([^"\']+)#',
            (string)file_get_contents(self::EXTENSION_PATH . 'ext_localconf.php'),
            $matches
        );

        self::assertNotEmpty($matches[1]);
        foreach ($matches[1] as $path) {
            self::assertFileExists(self::EXTENSION_PATH . $path);
        }
    }

    /**
     * @return list<string>
     */
    private function getConfigurationFiles(): array
    {
        $files = [];
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator(self::EXTENSION_PATH . 'Configuration', \FilesystemIterator::SKIP_DOTS)
        );
        foreach ($iterator as $file) {
            if ($file instanceof \SplFileInfo && in_array($file->getExtension(), ['php', 'xml'], true)) {
                $files[] = $file->getPathname();
            }
        }

        return $files;
    }
}
