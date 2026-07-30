<?php

namespace App\Services\Documentation\Helpers;


class TocGenerator
{

    public function generate(
        string $markdown
    ): array {

        $lines = explode(
            PHP_EOL,
            $markdown
        );


        $toc = [];


        foreach ($lines as $line) {

            if (
                preg_match(
                    '/^(#{1,3})\s(.+)$/',
                    $line,
                    $matches
                )
            ) {

                $level = strlen(
                    $matches[1]
                );


                $title = trim(
                    $matches[2]
                );


                $toc[] = [
                    'level' => $level,
                    'title' => $title,
                    'id' => $this->slug($title)
                ];
            }
        }


        return $toc;
    }



    private function slug(string $text): string
    {
        return preg_replace(
            '/[^a-z0-9]+/',
            '-',
            strtolower($text)
        );
    }
}
