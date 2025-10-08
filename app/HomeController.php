<?php

namespace App;

use Tempest\Http\GenericResponse;
use Tempest\Http\Response;
use Tempest\Http\Status;
use Tempest\Router\Get;
use Tempest\View\View;

use function Tempest\view;

final readonly class HomeController
{
    #[Get('/')]
    public function __invoke(): Response
    {
        return new GenericResponse(
            status: Status::OK,
            body: 'Hello world!'
        );
    }
}
