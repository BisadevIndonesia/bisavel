<?php

namespace App\Services\Documentation\Helpers;

use League\CommonMark\MarkdownConverter;

class MarkdownRenderer
{
    protected MarkdownConverter $converter;

    public function __construct()
    {
        $this->converter = new MarkdownConverter(

            MarkdownEnvironment::make()

        );
    }

    public function render(string $markdown): string
    {
        return $this->converter
            ->convert(app(MetadataGenerator::class)->removeFrontMatter($markdown))
            ->getContent();
    }
}
