<?php

namespace Tests\Preinsext\Functional;

use GuzzleHttp\Client;
use GuzzleHttp\Cookie\CookieJar;
use PHPUnit\Framework\TestCase;

// docker exec -it php735 bash
// cd preinsext
// vendor/bin/phpunit app/tests/Preinsext/Functional/WorkflowActionsHttpFunctionalTest.php --do-not-cache-result
class WorkflowActionsHttpFunctionalTest extends TestCase
{
    /** @var Client */
    private $client;

    /** @var string */
    private $mailpitApiUri;

    /** @var string */
    private $tipodoc;

    /** @var string */
    private $numdoc;

    protected function setUp(): void
    {
        foreach ([
            'PREINSEXT_FUNCTIONAL_ENABLED',
            'PREINSEXT_FUNCTIONAL_BASE_URI',
            'PREINSEXT_FUNCTIONAL_TIPODOC',
            'PREINSEXT_FUNCTIONAL_NUMDOC',
            'PREINSEXT_FUNCTIONAL_RESET_URI',
            'PREINSEXT_FUNCTIONAL_MAILPIT_API_URI',
        ] as $name) {
            if (!$this->env($name)) {
                self::markTestSkipped(sprintf('Missing %s; HTTP workflow tests require the dedicated test environment.', $name));
            }
        }

        if ($this->env('PREINSEXT_FUNCTIONAL_ENABLED') !== '1') {
            self::markTestSkipped('Set PREINSEXT_FUNCTIONAL_ENABLED=1 to enable mutating HTTP workflow tests.');
        }

        $this->tipodoc = $this->env('PREINSEXT_FUNCTIONAL_TIPODOC');
        $this->numdoc = $this->env('PREINSEXT_FUNCTIONAL_NUMDOC');
        $this->mailpitApiUri = rtrim($this->env('PREINSEXT_FUNCTIONAL_MAILPIT_API_URI'), '/') . '/';

        $setupClient = new Client(['http_errors' => false, 'timeout' => 10]);
        $reset = $setupClient->post($this->env('PREINSEXT_FUNCTIONAL_RESET_URI'));
        self::assertGreaterThanOrEqual(200, $reset->getStatusCode(), 'The test fixture reset endpoint must respond successfully.');
        self::assertLessThan(300, $reset->getStatusCode(), 'The test fixture reset endpoint must respond successfully.');

        $mailpit = $setupClient->get($this->mailpitApiUri . 'api/v1/messages');
        self::assertSame(200, $mailpit->getStatusCode(), 'Mailpit must be reachable before HTTP actions can queue email.');

        $this->client = new Client([
            'base_uri' => rtrim($this->env('PREINSEXT_FUNCTIONAL_BASE_URI'), '/') . '/',
            'http_errors' => false,
            'allow_redirects' => false,
            'cookies' => new CookieJar(),
            'timeout' => 30,
        ]);
    }

    public function testRecordarReferenciaRespondsAndIsIdempotentWithinTheSession(): void
    {
        $this->acceder();
        $messagesBefore = $this->mailCount();

        $first = $this->client->post('referencia/recordar');
        $second = $this->client->post('referencia/recordar');

        self::assertSame(200, $first->getStatusCode());
        self::assertSame(200, $second->getStatusCode());
        self::assertNotSame((string) $first->getBody(), (string) $second->getBody());
        $this->assertMailDeliveredSince($messagesBefore);
    }

    public function testNuevaSolicitudCreatesDraftAndRedirectsIntoWizard(): void
    {
        $this->acceder();

        $response = $this->client->post('solicitud/nueva');

        self::assertSame(302, $response->getStatusCode());
        self::assertStringContainsString('solicitud/tipo-curso', (string) $response->getHeaderLine('Location'));
    }

    public function testRegistrarCompletesDraftAndRedirectsToReceipt(): void
    {
        $this->acceder();
        $newResponse = $this->client->post('solicitud/nueva');
        self::assertSame(302, $newResponse->getStatusCode());
        $messagesBefore = $this->mailCount();

        // The controller sends this command to the configured Mailpit-backed async runner.
        $response = $this->client->post('solicitud/registrar', [
            'form_params' => [
                'form' => [
                    'acepto_condiciones' => '1',
                    'consiento_imagen' => '1',
                ],
            ],
        ]);

        self::assertSame(302, $response->getStatusCode());
        self::assertStringContainsString('solicitud/resguardo', (string) $response->getHeaderLine('Location'));
        $this->assertMailDeliveredSince($messagesBefore);
    }

    private function acceder(): void
    {
        $page = $this->client->get('');
        self::assertSame(200, $page->getStatusCode());
        preg_match('/name="form\[_token\]" value="([^"]+)"/', (string) $page->getBody(), $matches);
        self::assertNotEmpty($matches, 'Access form must expose its CSRF token.');

        $response = $this->client->post('', [
            'form_params' => [
                'form' => [
                    'tipoDocumento' => $this->tipodoc,
                    'numDocumento' => $this->numdoc,
                    'aceptoPolitica' => '1',
                    '_token' => $matches[1],
                ],
            ],
        ]);

        self::assertSame(302, $response->getStatusCode(), 'The reserved applicant must be accepted by the access flow.');
    }

    private function env(string $name): ?string
    {
        $value = getenv($name);

        return $value === false || $value === '' ? null : $value;
    }

    private function mailCount(): int
    {
        $response = (new Client(['http_errors' => false, 'timeout' => 10]))
            ->get($this->mailpitApiUri . 'api/v1/messages');
        self::assertSame(200, $response->getStatusCode(), 'Mailpit API must remain reachable.');
        $payload = json_decode((string) $response->getBody(), true);
        self::assertIsArray($payload);

        return isset($payload['total']) ? (int) $payload['total'] : count($payload['messages'] ?? []);
    }

    private function assertMailDeliveredSince(int $previousCount): void
    {
        $deadline = microtime(true) + 10;
        do {
            if ($this->mailCount() > $previousCount) {
                return;
            }

            usleep(250000);
        } while (microtime(true) < $deadline);

        self::fail('The HTTP action did not produce a message in Mailpit. Check the test MAIL_DSN and async command runner.');
    }
}
