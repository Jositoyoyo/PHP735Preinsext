<?php

namespace Tests\Backoffice\Functional\Login;

use GuzzleHttp\Client;
use PHPUnit\Framework\TestCase;

// docker exec -it php735 bash
// cd preinsext
// vendor/bin/phpunit app/tests/Backoffice/Functional/LoginControllerTest.php --do-not-cache-result 
class LoginControllerTest extends TestCase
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

    public function testGetLoginMuestraFormulario(): void
    {
        $response = $this->client->get('');

        self::assertSame(200, $response->getStatusCode());

        $html = (string) $response->getBody();

        self::assertStringContainsString('<form', $html);
        self::assertStringContainsString('login_form[email]', $html);
        self::assertStringContainsString('login_form[password]', $html);
    }

    public function testPostLoginCredencialesInvalidasMuestraError(): void
    {
        $response = $this->client->post('', [
            'form_params' => [
                'login_form' => [
                    'email' => 'no-existe@example.com',
                    'password' => 'bad-password',
                ],
            ],
        ]);

        self::assertSame(302, $response->getStatusCode());
    }
}
