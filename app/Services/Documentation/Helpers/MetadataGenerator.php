<?php

namespace App\Services\Documentation\Helpers;


use Symfony\Component\Yaml\Yaml;


class MetadataGenerator
{

    public function generate(string $markdown): array
    {

        if (
            !str_starts_with($markdown, '---')
        ) {
            return [];
        }


        preg_match(
            '/^---(.*?)---/s',
            $markdown,
            $matches
        );


        if (!isset($matches[1])) {
            return [];
        }


        return Yaml::parse(
            $matches[1]
        );
    }

    /**
     * Menghapus YAML Front Matter dari markdown.
     */
    public function removeFrontMatter(string $markdown): string
    {
        return preg_replace(
            '/^---\R.*?\R---\R?/s',
            '',
            $markdown,
            1
        );
    }
}
