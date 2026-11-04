<?php

namespace Preinsext\Presentation\Controller\Error;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class ErrorViewController extends \Base\Shared\Presentation\Controller\WebController
{

    /**
     * @Route("/error/{type}", name="error_page", methods={"GET"})
     */
    public function __invoke(Request $request): Response
    {

        $errorType = $request->attributes->get('type', 'generic');

        switch ($errorType) {
            case 'unauthorized':
                $title = 'app.error.access_denied_title';
                $message = 'app.error.access_denied_message';
                $statusCode = Response::HTTP_FORBIDDEN;
                break;
            
            case 'not-found':
                $title = 'app.error.not_found_title';
                $message = 'app.error.not_found_moved_message';
                $statusCode = Response::HTTP_NOT_FOUND;
                break;

            case 'generic':
            default:
                $title = 'app.error.generic_title';
                $message = 'app.error.generic_message';
                $statusCode = Response::HTTP_INTERNAL_SERVER_ERROR;
                break;
        }

        return $this->render('@preinsext/errors/index.html.twig', [
            'title' => $title,
            'message' => $message,
        ], $statusCode);
    }
}
