<?php

namespace App\Repository\Documentation;

use Illuminate\Support\Facades\File;

class DocumentationRepository
{
    public function readMarkdown(string $version, string $page): string
    {
        $path = resource_path("docs/{$version}/{$page}.md");

        if (! File::exists($path)) {
            abort(404);
        }

        return File::get($path);
    }

    public function readSidebar(string $version): array
    {
        $sidebar = require resource_path("docs/$version/sidebar.php");

        if (!$sidebar) {
            abort(404);
        }

        return $sidebar;
    }
}
