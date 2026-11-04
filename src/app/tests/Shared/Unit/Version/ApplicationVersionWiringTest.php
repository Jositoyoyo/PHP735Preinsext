<?php

namespace Tests\Shared\Unit\Version;

use PHPUnit\Framework\TestCase;
use Symfony\Component\Yaml\Yaml;
use Twig\Environment;
use Twig\Loader\ArrayLoader;
use Twig\TwigFilter;
use Twig\TwigFunction;

class ApplicationVersionWiringTest extends TestCase
{
    public function testRootVersionUsesTheJsonContract(): void
    {
        $root = dirname(__DIR__, 5);
        $metadata = json_decode((string) file_get_contents($root . '/VERSION.json'), true);

        self::assertSame('20260826', $metadata['version']);
        self::assertFileExists($root . '/VERSION.json');
        self::assertFalse(file_exists($root . '/VERSION'));

        foreach ([
            $root . '/app/backoffice/Presentation/TwigExtensions/BackofficeTwigExtension.php',
            $root . '/app/preinsext/Presentation/TwigExtensions/PreinsextTwigExtension.php',
        ] as $readerPath) {
            self::assertStringContainsString('VERSION.json', (string) file_get_contents($readerPath));
        }
        self::assertArrayHasKey('hash', $metadata['commit']);
        self::assertArrayHasKey('message', $metadata['commit']);
        self::assertSame(['created', 'modified', 'deleted'], array_keys($metadata['commit']['files']));
    }

    public function testObsoleteConfigLoaderIsNoLongerUsed(): void
    {
        $root = dirname(__DIR__, 5);

        foreach ([
            $root . '/app/preinsext/Presentation/Config/config.php',
            $root . '/app/backoffice/Presentation/Config/config.php',
        ] as $path) {
            $config = (string) file_get_contents($path);
            self::assertStringNotContainsString('/version.php', $config);
            self::assertStringNotContainsString("'app_version'", $config);
        }
    }

    public function testOnlyBackofficeExposesVersionDetails(): void
    {
        $root = dirname(__DIR__, 5);
        $backoffice = (string) file_get_contents(
            $root . '/app/backoffice/Presentation/TwigExtensions/BackofficeTwigExtension.php'
        );
        $preinsext = (string) file_get_contents(
            $root . '/app/preinsext/Presentation/TwigExtensions/PreinsextTwigExtension.php'
        );

        self::assertStringContainsString("new TwigFunction('app_version_details'", $backoffice);
        self::assertStringNotContainsString("new TwigFunction('app_version_details'", $preinsext);
    }

    public function testBackofficeVersionDetailTranslationsAreValid(): void
    {
        $root = dirname(__DIR__, 5);
        $spanish = Yaml::parseFile($root . '/app/backoffice/Presentation/Translations/messages.es.yaml');
        $english = Yaml::parseFile($root . '/app/backoffice/Presentation/Translations/messages.en.yaml');

        self::assertSame('Versión %version%', $spanish['app']['footer']['version_details']['title']);
        self::assertSame('Version %version%', $english['app']['footer']['version_details']['title']);
        self::assertArrayHasKey('unavailable', $spanish['app']['footer']['version_details']);
        self::assertArrayHasKey('unavailable', $english['app']['footer']['version_details']);
        self::assertSame('Espacio en disco', $spanish['app']['footer']['version_details']['disk_title']);
        self::assertSame('Disk space', $english['app']['footer']['version_details']['disk_title']);
        self::assertArrayHasKey('disk_unavailable', $spanish['app']['footer']['version_details']);
        self::assertArrayHasKey('disk_unavailable', $english['app']['footer']['version_details']);
    }

    public function testFootersCompileAndBackofficeEscapesGitContent(): void
    {
        $metadata = [
            'available' => true,
            'commit' => [
                'hash' => str_repeat('a', 40),
                'message' => '<script>alert(1)</script>',
                'files' => [
                    'created' => ['<img src=x onerror=alert(1)>'],
                    'modified' => [],
                    'deleted' => [],
                ],
            ],
        ];
        $twig = $this->createFooterTwig($metadata, [
            'total' => 10.0,
            'used' => 4.25,
            'free' => 5.75,
        ]);

        $rendered = $twig->render('backoffice');

        self::assertStringContainsString('host - desarrollo -', $rendered);
        self::assertStringContainsString('&lt;script&gt;alert(1)&lt;/script&gt;', $rendered);
        self::assertStringContainsString('&lt;img src=x onerror=alert(1)&gt;', $rendered);
        self::assertStringNotContainsString('<script>alert(1)</script>', $rendered);
        self::assertStringContainsString('10.00 GB', $rendered);
        self::assertStringContainsString('4.25 GB', $rendered);
        self::assertStringContainsString('5.75 GB', $rendered);
        self::assertStringContainsString('host - desarrollo - 20260826', $twig->render('preinsext'));
    }

    public function testBackofficeHidesDiskErrorDetails(): void
    {
        $twig = $this->createFooterTwig(
            ['available' => false],
            ['error' => 'No se puede leer /ruta/secreta']
        );

        $rendered = $twig->render('backoffice');

        self::assertStringContainsString('app.footer.version_details.disk_unavailable', $rendered);
        self::assertStringNotContainsString('/ruta/secreta', $rendered);
    }

    private function createFooterTwig(array $metadata, array $diskSpace): Environment
    {
        $root = dirname(__DIR__, 5);
        $backoffice = (string) file_get_contents(
            $root . '/app/backoffice/Presentation/Views/themes/white/_footer.html.twig'
        );
        $preinsext = (string) file_get_contents(
            $root . '/app/preinsext/Presentation/Views/themes/white/footer.html.twig'
        );
        $twig = new Environment(new ArrayLoader([
            'backoffice' => $backoffice,
            'preinsext' => $preinsext,
        ]), ['autoescape' => 'html']);
        $twig->addFilter(new TwigFilter('trans', static function ($value, array $parameters = []) {
            return strtr($value, $parameters);
        }));
        $twig->addFunction(new TwigFunction('hostname', static function () {
            return 'host';
        }));
        $twig->addFunction(new TwigFunction('enviroment', static function () {
            return 'desarrollo';
        }));
        $twig->addFunction(new TwigFunction('app_version', static function () {
            return '20260826';
        }));
        $twig->addFunction(new TwigFunction('app_version_details', static function () use ($metadata) {
            return $metadata;
        }));
        $twig->addFunction(new TwigFunction('asset', static function ($path) {
            return '/' . $path;
        }));
        $twig->addFunction(new TwigFunction('showDiskSpace', static function ($path) use ($diskSpace) {
            return $diskSpace;
        }));
        $twig->addGlobal('disk_path', '/project');

        return $twig;
    }
}
