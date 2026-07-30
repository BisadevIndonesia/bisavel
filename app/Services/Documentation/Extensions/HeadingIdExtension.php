<?php

namespace App\Services\Documentation\Extensions;

use League\CommonMark\Environment\EnvironmentBuilderInterface;
use League\CommonMark\Extension\CommonMark\Node\Block\Heading;
use League\CommonMark\Extension\ExtensionInterface;
use League\CommonMark\Node\Node;
use League\CommonMark\Renderer\ChildNodeRendererInterface;
use League\CommonMark\Renderer\NodeRendererInterface;

class HeadingIdExtension implements ExtensionInterface
{
    public function register(EnvironmentBuilderInterface $environment): void
    {
        $environment->addRenderer(
            Heading::class,
            new class implements NodeRendererInterface {
                public function render(Node $node, ChildNodeRendererInterface $childRenderer)
                {
                    /** @var Heading $node */
                    $level = $node->getLevel();

                    $text = $childRenderer->renderNodes($node->children());

                    $id = strtolower($text);

                    $id = preg_replace('/[^a-z0-9]+/', '-', $id);

                    $id = trim($id, '-');

                    return sprintf(
                        '<h%d id="%s">%s</h%d>',
                        $level,
                        trim($id, '-'),
                        $text,
                        $level
                    );
                }
            }
        );
    }
}
