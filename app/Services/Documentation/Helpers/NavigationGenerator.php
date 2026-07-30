<?php

namespace App\Services\Documentation\Helpers;


class NavigationGenerator
{

    public function generate(
        array $pages,
        string $currentSlug
    ): array {

        $flat = $this->flatten($pages);


        $index = collect($flat)
            ->search(
                fn($page) =>
                $page['slug'] === $currentSlug
            );


        return [

            'previous' =>
            $flat[$index - 1] ?? null,


            'next' =>
            $flat[$index + 1] ?? null

        ];
    }



    private function flatten(
        array $items
    ): array {

        $result = [];


        foreach ($items as $item) {


            if (isset($item['slug'])) {

                $result[] = $item;
            }


            if (isset($item['children'])) {

                $result = array_merge(
                    $result,
                    $this->flatten(
                        $item['children']
                    )
                );
            }
        }


        return $result;
    }
}
