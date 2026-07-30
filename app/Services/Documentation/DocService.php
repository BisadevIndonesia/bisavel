<?php

namespace App\Services\Documentation;

use App\Repository\Documentation\DocumentationRepository;
use App\Services\Documentation\Helpers\MarkdownRenderer;
use App\Services\Documentation\Helpers\MetadataGenerator;
use App\Services\Documentation\Helpers\NavigationGenerator;
use App\Services\Documentation\Helpers\TocGenerator;
use League\CommonMark\CommonMarkConverter;

class DocService
{
    public function __construct(
        protected DocumentationRepository $documentationRepository,
        protected CommonMarkConverter $converter,
        protected TocGenerator $tocGenerator,
        protected MetadataGenerator $metadataGenerator,
        protected NavigationGenerator $navigationGenerator,
        protected MarkdownRenderer $markdownRenderer
    ) {}

    /**
     * Get content
     */
    public function getPage(
        string $version,
        string $page
    ): array {
        $markdown = $this->documentationRepository->readMarkdown($version, $page);
        $sidebar = $this->documentationRepository->readSidebar($version);

        $toc = $this->tocGenerator->generate($markdown);

        $content = $this->markdownRenderer->render($markdown);

        $metadata = $this->metadataGenerator->generate($markdown);

        $navigation = $this->navigationGenerator->generate($sidebar, $page);

        return [
            'sidebar' => $sidebar,
            'tableOfContents' => $toc,
            'content' => $content,
            'metadata' => $metadata,
            'navigation' => $navigation,
            'version' => $version,
            'page' => $page,
        ];
    }
}
