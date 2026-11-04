<?php

namespace Tests\Backoffice\Functional\Login;

use GuzzleHttp\Client;
use PHPUnit\Framework\TestCase;

// docker exec -it php735 bash
// cd preinsext
// vendor/bin/phpunit app/tests/Backoffice/Functional/LoginRecoverCredentialsFormControllerTest.php --do-not-cache-result
class LoginRecoverCredentialsFormControllerTest extends TestCase
{
    /** @var Client */
    private $client;

    protected function setUp(): void
    {
        $this->client = new Client([
            'base_uri' => getenv('BACKOFFICE_FUNCTIONAL_BASE_URI') ?: 'http://localhost/preinsext/backoffice.php',
            'http_errors' => false,
            'allow_redirects' => false,
            'cookies' => true,
        ]);
    }

    public function testGetRecoverCredentialsMuestraFormulario(): void
    {
        $response = $this->client->get('./backoffice.php/recuperar-credenciales');

        self::assertSame(200, $response->getStatusCode());

        $html = (string) $response->getBody();

        self::assertStringContainsString('<form', $html);
        self::assertStringContainsString('recover_credentials_form[email]', $html);
        self::assertStringContainsString('Enviar credenciales', $html);
    }

    public function testPostRecoverCredentialsRedirigeYMuestraConfirmacion(): void
    {
        $response = $this->client->post('./backoffice.php/recuperar-credenciales', [
            'form_params' => [
                'recover_credentials_form' => [
                    'email' => 'no-existe@example.com',
                ],
            ],
        ]);

        self::assertSame(302, $response->getStatusCode());

        $loginResponse = $this->client->get('');

        self::assertSame(200, $loginResponse->getStatusCode());
        self::assertStringContainsString(
            'Te hemos enviado unas credenciales temporales por correo electrónico.',
            (string) $loginResponse->getBody()
        );
    }
}
