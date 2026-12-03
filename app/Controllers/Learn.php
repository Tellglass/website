<?php

namespace App\Controllers;

use App\Libraries\CourseService;

class Learn extends BaseController
{
    public function index(): string
    {
        return $this->render('learn/index', [
            'title' => 'Learn',
        ]);
    }

    public function individuals(): string
    {
        return $this->hub('individuals');
    }

    public function professionals(): string
    {
        return $this->hub('professionals');
    }

    public function individualsChapter(string $slug): string
    {
        return $this->chapter('individuals', $slug);
    }

    public function professionalsChapter(string $slug): string
    {
        return $this->chapter('professionals', $slug);
    }

    private function hub(string $courseId): string
    {
        $courses = new CourseService();
        $meta    = $courses->getMetadata($courseId);
        if ($meta === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return $this->render('learn/hub', [
            'title'       => $meta['title'] ?? ucfirst($courseId),
            'description' => (string) ($meta['description'] ?? ''),
            'course'      => $meta,
            'courseId'    => $courseId,
        ]);
    }

    private function chapter(string $courseId, string $slug): string
    {
        $courses = new CourseService();
        $chapter = $courses->getChapter($courseId, $slug);
        if ($chapter === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $title = $chapter['frontmatter']['title']
            ?? ($chapter['meta']['title'] ?? $slug);
        $description = (string) (
            $chapter['frontmatter']['description']
            ?? ($chapter['meta']['description'] ?? '')
        );

        return $this->render('learn/chapter', [
            'title'       => $title,
            'description' => $description,
            'chapter'     => $chapter,
            'courseId'    => $courseId,
        ]);
    }
}
