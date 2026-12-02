<?php

namespace App\Libraries;

use Config\Tellglass;

class CourseService
{
    private string $contentPath;
    private MarkdownService $markdown;

    public function __construct(?Tellglass $config = null, ?MarkdownService $markdown = null)
    {
        $config ??= config('Tellglass');
        $this->contentPath = rtrim($config->contentPath, '/\\');
        $this->markdown    = $markdown ?? new MarkdownService($config);
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getMetadata(string $courseId): ?array
    {
        $path = $this->contentPath . DIRECTORY_SEPARATOR . 'courses' . DIRECTORY_SEPARATOR
            . $courseId . DIRECTORY_SEPARATOR . 'metadata.json';

        if (! is_file($path)) {
            return null;
        }

        $data = json_decode((string) file_get_contents($path), true);

        return is_array($data) ? $data : null;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getChapter(string $courseId, string $slug): ?array
    {
        $meta = $this->getMetadata($courseId);
        if ($meta === null) {
            return null;
        }

        $chapters = $meta['chapters'] ?? [];
        $index    = null;
        foreach ($chapters as $i => $chapter) {
            if (($chapter['slug'] ?? '') === $slug) {
                $index = $i;
                break;
            }
        }

        if ($index === null) {
            // Still allow loading by filename even if not listed
            $loaded = $this->markdown->loadCourseChapter($courseId, $slug);
            if ($loaded['html'] === '') {
                return null;
            }

            return [
                'slug'               => $slug,
                'number'             => null,
                'frontmatter'        => $loaded['frontmatter'],
                'html'               => $loaded['html'],
                'previous'           => null,
                'next'               => null,
                'course'             => $meta,
            ];
        }

        $loaded = $this->markdown->loadCourseChapter($courseId, $slug);
        if ($loaded['html'] === '') {
            return null;
        }

        return [
            'slug'        => $slug,
            'number'      => $index + 1,
            'meta'        => $chapters[$index],
            'frontmatter' => $loaded['frontmatter'],
            'html'        => $loaded['html'],
            'previous'    => $chapters[$index - 1] ?? null,
            'next'        => $chapters[$index + 1] ?? null,
            'course'      => $meta,
        ];
    }
}
