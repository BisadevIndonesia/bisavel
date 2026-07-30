<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\Documentation\DocService;

class DocsController extends Controller
{
    public function __construct(
        protected DocService $docService,
    ) {}
    public function index($version = '11.x', $page = 'installation')
    {
        $page = $this->docService->getPage($version, $page);

        return view('pages.docs.show', $page);
    }
}
