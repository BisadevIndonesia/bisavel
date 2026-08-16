<?php

namespace App\Services\Documentation\Helpers;

use App\Services\Documentation\Extensions\HeadingIdExtension;
use League\CommonMark\Environment\Environment;
use League\CommonMark\Extension\CommonMark\CommonMarkCoreExtension;
use League\CommonMark\Extension\Table\TableExtension;

class MarkdownEnvironment
{
    public static function make(): Environment
    {
        $environment = new Environment([]);

        $environment->addExtension(new HeadingIdExtension());
        $environment->addExtension(new CommonMarkCoreExtension());
        $environment->addExtension(new TableExtension());

        return $environment;
    }
}
