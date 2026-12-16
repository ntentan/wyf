<?php

namespace ntentan\wyf\controllers;

use ntentan\http\filters\Get;
use ntentan\http\Request;
use ntentan\http\Response;
use ntentan\http\StringStream;

class WyfCoreController
{
    public array $wyfModules {
        set => $this->wyfModules = $value;
        get => $this->wyfModules;
    }
    #[Get]
    public function modules(Response $response): Response
    {
        $modules = implode(", ", array_map(fn($x) => "\"$x\"", $this->wyfModules));
        return $response->withBody(new StringStream(<<<MODULES_JS
        export const MODULES = [$modules]
        MODULES_JS)
        )->withHeader('Content-Type', 'text/javascript');

    }
}
