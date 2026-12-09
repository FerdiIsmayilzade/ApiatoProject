<?php

namespace App\Containers\AppSection\Project\Tasks;

use App\Containers\AppSection\Blog\Models\Blog;
use App\Containers\AppSection\Profile\Models\Profile;
use App\Containers\AppSection\Project\Models\Project;
use App\Ship\Parents\Tasks\Task as ParentTask;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

final class ManagePortfolioImageTask extends ParentTask
{
    private const FOLDERS = ['profile' => 'profile', 'projects' => 'projects', 'blogs' => 'blogs'];

    public function store(UploadedFile $file, string $section): string
    {
        abort_unless(isset(self::FOLDERS[$section]), 400, 'Unknown portfolio image section.');

        $path = $file->storePublicly('portfolio/'.self::FOLDERS[$section], 'public');

        if (! $path) {
            throw new \RuntimeException('The image could not be stored. Please try again.');
        }

        return Storage::disk('public')->url($path);
    }

    /** Delete only managed uploads, and only after no portfolio record references the URL. */
    public function deleteIfUnreferenced(?string $url): void
    {
        $path = $this->managedPath($url);
        if ($path === null || $this->isReferenced($url)) {
            return;
        }

        Storage::disk('public')->delete($path);
    }

    private function managedPath(?string $url): ?string
    {
        if (! is_string($url) || trim($url) === '') {
            return null;
        }

        $parts = parse_url(trim($url));
        if (! is_array($parts)) {
            return null;
        }

        $urlHost = strtolower($parts['host'] ?? '');
        $appHost = strtolower((string) parse_url((string) config('app.url'), PHP_URL_HOST));
        if ($urlHost !== '' && ($appHost === '' || $urlHost !== $appHost)) {
            return null;
        }

        $urlPath = rawurldecode($parts['path'] ?? '');
        if (! preg_match('~^/storage/portfolio/(profile|projects|blogs)/([A-Za-z0-9._-]+)$~D', $urlPath, $matches)) {
            return null;
        }

        return 'portfolio/'.$matches[1].'/'.$matches[2];
    }

    private function isReferenced(string $url): bool
    {
        return Profile::query()->where('avatar_url', $url)->exists()
            || Project::query()->where('image_url', $url)->exists()
            || Blog::query()->where('cover_image', $url)->exists();
    }
}
