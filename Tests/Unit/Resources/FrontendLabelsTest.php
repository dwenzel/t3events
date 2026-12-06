<?php

declare(strict_types=1);

namespace DWenzel\T3events\Tests\Unit\Resources;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * Every label used by the frontend templates of the plugins (and the partials
 * they render) exists in the English and the German language file.
 */
class FrontendLabelsTest extends TestCase
{
    private const string PRIVATE_PATH = __DIR__ . '/../../../Resources/Private/';

    /**
     * @return array<string, array{string}>
     */
    public static function languageFileDataProvider(): array
    {
        return [
            'English' => ['locallang.xlf'],
            'German' => ['de.locallang.xlf'],
        ];
    }

    #[Test]
    #[DataProvider('languageFileDataProvider')]
    public function labelsOfFrontendTemplatesExist(string $languageFile): void
    {
        $ids = $this->labelIds(self::PRIVATE_PATH . 'Language/' . $languageFile);

        $missing = [];
        foreach ($this->usedKeys() as $key => $file) {
            if (!in_array($key, $ids, true)) {
                $missing[] = $key . ' (' . $file . ')';
            }
        }

        self::assertSame([], $missing);
    }

    /**
     * Keys built from field values in the templates: ticket class types
     * (TicketClass/List) and provider types (Performance/Item).
     */
    #[Test]
    #[DataProvider('languageFileDataProvider')]
    public function labelsOfFieldValuesExist(string $languageFile): void
    {
        $ids = $this->labelIds(self::PRIVATE_PATH . 'Language/' . $languageFile);
        $keys = [
            'tx_t3events_domain_model_ticketclass.type.0',
            'tx_t3events_domain_model_ticketclass.type.1',
            'tx_t3events_domain_model_ticketclass.type.2',
            'tx_t3events_domain_model_performance.provider_type.0',
            'tx_t3events_domain_model_performance.provider_type.1',
        ];

        self::assertSame([], array_values(array_diff($keys, $ids)));
    }

    #[Test]
    public function englishTitleLabelIsEnglish(): void
    {
        $xliff = (string)file_get_contents(self::PRIVATE_PATH . 'Language/locallang.xlf');

        self::assertMatchesRegularExpression(
            '#<trans-unit id="tx_t3events_domain_model_event.headline"[^>]*>\s*<source>Title</source>#',
            $xliff
        );
    }

    /**
     * Keys of f:translate in the templates of the event and performance
     * controller and in the partials they render (recursively). Keys built
     * from variables and keys of other extensions are skipped.
     *
     * @return array<string, string> key => file
     */
    private function usedKeys(): array
    {
        $files = [];
        foreach (['Event', 'Performance'] as $controller) {
            $files = array_merge($files, glob(self::PRIVATE_PATH . 'Templates/' . $controller . '/*.html') ?: []);
        }
        $seen = [];
        $keys = [];
        while ($files !== []) {
            $file = (string)array_pop($files);
            if (isset($seen[$file]) || !is_file($file)) {
                continue;
            }
            $seen[$file] = true;
            $content = (string)file_get_contents($file);

            preg_match_all('/partial="([^"]+)"/', $content, $partials);
            foreach ($partials[1] as $partial) {
                $files[] = self::PRIVATE_PATH . 'Partials/' . preg_replace('/\.html$/', '', $partial) . '.html';
            }

            preg_match_all(
                '/f:translate\(\s*key\s*:\s*\'([^\']+)\'([^)]*)\)|<f:translate\s+key="([^"]+)"([^>]*)>/',
                $content,
                $matches,
                PREG_SET_ORDER
            );
            foreach ($matches as $match) {
                $key = $match[1] !== '' ? $match[1] : ($match[3] ?? '');
                $arguments = ($match[2] ?? '') . ($match[4] ?? '');
                if (str_contains($key, '{')
                    || (str_contains($arguments, 'extensionName') && stripos($arguments, 't3events') === false)
                ) {
                    continue;
                }
                $keys[$key] = str_replace(self::PRIVATE_PATH, '', $file);
            }
        }
        ksort($keys);

        return $keys;
    }

    /**
     * @return list<string>
     */
    private function labelIds(string $file): array
    {
        preg_match_all('/<trans-unit id="([^"]+)"/', (string)file_get_contents($file), $matches);

        return $matches[1];
    }
}
