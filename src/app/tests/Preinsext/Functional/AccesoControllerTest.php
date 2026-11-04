<?php

namespace Tests\Preinsext\Functional;

use GuzzleHttp\Client;
use PHPUnit\Framework\TestCase;

// docker exec -it php735 bash
// cd preinsext
// vendor/bin/phpunit app/tests/Preinsext/Functional/AccesoControllerTest.php --do-not-cache-result
class AccesoHttpTest extends TestCase
{
    private Client $client;

    protected function setUp(): void
    {
        $this->client = new Client([
            'base_uri' => getenv('PREINSEXT_FUNCTIONAL_BASE_URI') ?: 'http://localhost/preinsext/',
            'http_errors' => false,
            'allow_redirects' => false,
            'cookies' => true,
        ]);
    }

    public function testGetAccesoMuestraFormulario(): void
    {
        $response = $this->client->get('');

        self::assertSame(200, $response->getStatusCode());

        $html = (string) $response->getBody();

        self::assertStringContainsString('<form', $html);
        self::assertStringContainsString('numDocumento', $html);
    }

    public function testPostAccesoDocumentoInvalidoMuestraError(): void
    {
        $token = $this->getCsrfToken();

        $response = $this->client->post('', [
            'form_params' => [
                'form' => [
                    'tipoDocumento' => 'DID',
                    'numDocumento' => 'ABC$%',
                    'aceptoPolitica' => '1',
                    '_token' => $token,
                ],
            ],
        ]);

        self::assertSame(200, $response->getStatusCode());

        $html = (string) $response->getBody();

        self::assertStringContainsString('The document number is not valid.', $html);
    }

    private function getCsrfToken(): string
    {
        $response = $this->client->get('');
        $html = (string) $response->getBody();

        self::assertSame(200, $response->getStatusCode());
        preg_match('/name="form\[_token\]" value="([^"]+)"/', $html, $matches);

        self::assertNotEmpty($matches);

        return $matches[1];
    }
}
