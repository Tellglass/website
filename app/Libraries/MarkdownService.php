<?php

namespace App\Libraries;

use Config\Tellglass;
use League\CommonMark\Environment\Environment;
use League\CommonMark\Extension\CommonMark\CommonMarkCoreExtension;
use League\CommonMark\Extension\GithubFlavoredMarkdownExtension;
use League\CommonMark\MarkdownConverter;

class MarkdownService
{
    private MarkdownConverter $converter;
    private string $contentPath;

    public function __construct(?Tellglass $config = null)
    {
        $config ??= config('Tellglass');
        $this->contentPath = rtrim($config->contentPath, '/\\');

        $environment = new Environment([
            'html_input'         => 'strip',
            'allow_unsafe_links' => false,
        ]);
        $environment->addExtension(new CommonMarkCoreExtension());
        $environment->addExtension(new GithubFlavoredMarkdownExtension());
        $this->converter = new MarkdownConverter($environment);
    }

    public function loadPage(string $pageName, ?string $locale = null): string
    {
        $locale ??= service('request')->getLocale();
        $candidates = [
            $this->contentPath . DIRECTORY_SEPARATOR . 'pages' . DIRECTORY_SEPARATOR . "{$pageName}.{$locale}.md",
            $this->contentPath . DIRECTORY_SEPARATOR . 'pages' . DIRECTORY_SEPARATOR . "{$pageName}.en.md",
        ];

        foreach ($candidates as $path) {
            if (is_file($path)) {
                return $this->toHtml((string) file_get_contents($path));
            }
        }

        return '';
    }

    /**
     * @return array{frontmatter: array<string, mixed>, html: string, raw: string}
     */
    public function loadCourseChapter(string $courseId, string $slug): array
    {
        $path = $this->contentPath . DIRECTORY_SEPARATOR . 'courses' . DIRECTORY_SEPARATOR
            . $courseId . DIRECTORY_SEPARATOR . "{$slug}.md";

        if (! is_file($path)) {
            return ['frontmatter' => [], 'html' => '', 'raw' => ''];
        }

        $raw = (string) file_get_contents($path);
        [$frontmatter, $body] = $this->parseFrontmatter($raw);

        return [
            'frontmatter' => $frontmatter,
            'html'        => $this->toHtml($body),
            'raw'         => $raw,
        ];
    }

    public function toHtml(string $markdown): string
    {
        return (string) $this->converter->convert($markdown);
    }

    /**
     * @return array{0: array<string, mixed>, 1: string}
     */
    private function parseFrontmatter(string $raw): array
    {
        if (! preg_match('/\A---\r?\n(.*?)\r?\n---\r?\n(.*)\z/s', $raw, $m)) {
            return [[], $raw];
        }

        $frontmatter = [];
        $lines       = preg_split('/\r?\n/', $m[1]) ?: [];
        $currentKey  = null;
        $listMode    = false;

        foreach ($lines as $line) {
            if (preg_match('/^([A-Za-z0-9_]+):\s*(.*)$/', $line, $km)) {
                $currentKey = $km[1];
                $value      = trim($km[2]);
                if ($value === '' || $value === '|' || $value === '>') {
                    $frontmatter[$currentKey] = [];
                    $listMode                 = true;
                } elseif (str_starts_with($value, '[') && str_ends_with($value, ']')) {
                    $inner = trim($value, '[]');
                    $frontmatter[$currentKey] = $inner === ''
                        ? []
                        : array_map(static fn ($v) => trim($v, " \t\"'"), explode(',', $inner));
                    $listMode = false;
                } else {
                    $frontmatter[$currentKey] = trim($value, "\"'");
                    $listMode                 = false;
                }
                continue;
            }

            if ($listMode && $currentKey !== null && preg_match('/^\s*-\s+(.*)$/', $line, $lm)) {
                if (! is_array($frontmatter[$currentKey])) {
                    $frontmatter[$currentKey] = [];
                }
                $frontmatter[$currentKey][] = trim($lm[1], "\"'");
            }
        }

        return [$frontmatter, $m[2]];
    }
}
