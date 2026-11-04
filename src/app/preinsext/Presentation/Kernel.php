<?php

namespace Preinsext\Presentation;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Exception\ResourceNotFoundException;
use Symfony\Component\Routing\Exception\MethodNotAllowedException;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Twig\Environment as TwigEnvironment;
use Psr\Log\LoggerInterface;
use Throwable;
use Base\Shared\Presentation\Kernel\KernelApplication;

/**
 * Clase Kernel personalizada para el proyecto.
 * Maneja excepciones y renderiza respuestas adecuadas.
 * @version 1.0.0
 */
class Kernel extends KernelApplication
{

    /** @var TwigEnvironment */
    private $twig;

    public function __construct(
        EventDispatcherInterface $dispatcher, 
        LoggerInterface $logger, 
        TwigEnvironment $twig
    ){
        parent::__construct($dispatcher, $logger);
        $this->twig = $twig;
    }
    
    /**
     * {@inheritdoc}
     */
    protected function handleThrowable(Throwable $e): Response
    {
        $this->logger->critical('[Kernel] Unhandled exception', [
            'message' => $e->getMessage(),
            'trace'   => $e->getTraceAsString(),
        ]);

        // Not Found
        if ($e instanceof ResourceNotFoundException) {
            return new Response(
                $this->twig->render('@preinsext/errors/404.html.twig'),
                404
            );
        }

        // Method Not Allowed
        if ($e instanceof MethodNotAllowedException) {
            return new Response(
                $this->twig->render('@preinsext/errors/405.html.twig'),
                405
            );
        }

        if ($this->container->getParameter('app_show_errors')) {
            return new Response(
                nl2br($e->getMessage() . "\n\n" . $e->getTraceAsString()),
                500
            );
        }

        return new Response(
            $this->twig->render('@preinsext/errors/500.html.twig'),
            500
        );
    }


}
