<?php

namespace DRP\CsrAlerts\Tests;

use App\Models\User;
use DRP\CsrAlerts\{AlertTotalsController, BulletinWidget, Outage, OutageController, PluginMenu, PluginProvider, PluginSettings};
use Illuminate\Config\Repository;
use Illuminate\Contracts\Auth\Access\Gate as GateContract;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Facade, Gate};
use Illuminate\Validation\ValidationException;
use LibreNMS\Interfaces\Plugins\PluginManagerInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final class PluginTest extends TestCase
{
    private const MIGRATION = 'database/migrations/2026_12_24_000001_create_csr_outages_table.php';

    private Application $app;
    private PluginManagerInterface $plugins;
    private User $user;
    private bool $allowed = true;

    public static function setUpBeforeClass(): void
    {
        // Use real LibreNMS models, but never bootstrap its application or read its .env.
        $root = getenv('LIBRENMS_ROOT') ?: '/opt/librenms';
        if (! is_file($root . '/vendor/autoload.php')) {
            self::fail('Set LIBRENMS_ROOT to a LibreNMS checkout with Composer dependencies installed.');
        }
        $loader = require $root . '/vendor/autoload.php';
        $loader->unregister();
        $loader->register(false); // Prefer the plugin under test over installed releases.
    }

    protected function setUp(): void
    {
        $this->app = $app = new Application(dirname(__DIR__, 2));
        Facade::clearResolvedInstances();
        Facade::setFacadeApplication($app);
        $app->instance('config', new Repository([
            'app' => ['locale' => 'en', 'fallback_locale' => 'en', 'timezone' => 'UTC'],
            'database' => ['default' => 'test', 'connections' => [
                'test' => ['driver' => 'sqlite', 'database' => ':memory:'],
            ]],
            'view' => ['paths' => [], 'compiled' => $app->basePath('.phpunit.cache/views')],
            'session' => ['driver' => 'array'],
        ]));
        $app->instance('request', Request::create('/'));
        foreach ([
            \Illuminate\Filesystem\FilesystemServiceProvider::class,
            \Illuminate\Database\DatabaseServiceProvider::class,
            \Illuminate\Translation\TranslationServiceProvider::class,
            \Illuminate\Validation\ValidationServiceProvider::class,
            \Illuminate\View\ViewServiceProvider::class,
            \Illuminate\Session\SessionServiceProvider::class,
            \Illuminate\Foundation\Providers\FoundationServiceProvider::class,
        ] as $provider) {
            $app->register($provider);
        }
        $this->user = new User(['username' => 'Operator']);
        $app->instance(GateContract::class, new \Illuminate\Auth\Access\Gate($app, fn () => $this->user));
        Gate::before(fn () => $this->allowed);
        $this->plugins = $this->createStub(PluginManagerInterface::class);
        $this->plugins->method('pluginEnabled')->willReturn(true);
        $app->instance(PluginManagerInterface::class, $this->plugins);
        $app->register(PluginProvider::class);
        $app->boot();
        $app['router']->getRoutes()->refreshNameLookups();
        (require $app->basePath(self::MIGRATION))->up();
    }

    protected function tearDown(): void
    {
        DB::disconnect();
        Facade::clearResolvedInstances();
        $this->app->flush();
    }

    public function testMigrationCanBeRolledBackAndReappliedInMemory(): void
    {
        self::assertSame(':memory:', DB::connection()->getDatabaseName());
        $schema = DB::connection()->getSchemaBuilder();
        $migration = require $this->app->basePath(self::MIGRATION);
        $migration->down();
        self::assertFalse($schema->hasTable('csr_outages'));
        $migration->up();
        self::assertTrue($schema->hasColumns('csr_outages', ['revision', 'resolved_at', 'updated_by']));
    }

    private function request(array $values = []): Request
    {
        $request = Request::create('/', 'POST', $values);
        $request->setUserResolver(fn () => $this->user);

        return $request;
    }

    private function fields(): array
    {
        return [
            'area' => 'Carlton, TX', 'message' => 'Fiber repair <script>', 'severity' => 'outage',
            'starts_at' => now()->subHour()->format('Y-m-d\TH:i'), 'estimated_end' => null,
        ];
    }

    public function testPublishEditResolveAndKeepFinalHistory(): void
    {
        $controller = new OutageController($this->plugins);
        $widget = new BulletinWidget($this->plugins);
        self::assertSame('Active Outage Bulletins', $widget->getTitle());
        self::assertFalse($controller->form()['item']->exists);
        $controller->save($this->request($this->fields()));
        $item = $controller->index()['items']->sole();
        self::assertSame('Operator', $item->updated_by);
        self::assertSame($item->id, $controller->form($item->id)['item']->id);
        $html = $widget->getView($this->request())->render();
        self::assertStringContainsString('Fiber repair &lt;script&gt;', $html);
        self::assertStringNotContainsString('Operator', $html);
        $update = ['revision' => 1, 'message' => 'Restored'] + $this->fields();
        $controller->save($this->request($update), $item->id);
        self::assertSame(2, $item->refresh()->revision);
        $controller->resolve($this->request(['revision' => 2]), $item->id);
        self::assertSame('Restored', $controller->history()['items']->sole()->message);
        self::assertStringContainsString('No active outage bulletins', $widget->getView($this->request())->render());
    }

    public function testStaleEditsAndResolutionsCannotOverwriteANewerMessage(): void
    {
        $controller = new OutageController($this->plugins);
        $controller->save($this->request($this->fields()));
        $id = Outage::sole()->id;
        $controller->save($this->request(['revision' => 1, 'message' => 'Current'] + $this->fields()), $id);
        $controller->save($this->request(['revision' => 1] + $this->fields()), $id);
        $controller->resolve($this->request(['revision' => 1]), $id);
        self::assertSame('Current', Outage::active()->sole()->message);
        self::assertSame(2, Outage::sole()->revision);
    }

    public static function invalidFields(): iterable
    {
        yield 'empty area' => ['area', ''];
        yield 'unknown severity' => ['severity', 'resolved'];
        yield 'missing message' => ['message', ''];
        yield 'message length' => ['message', str_repeat('x', 2001)];
        yield 'future outage' => ['starts_at', '2099-03-04T12:00'];
        yield 'end before start' => ['estimated_end', '2000-01-01T12:00'];
    }

    #[DataProvider('invalidFields')]
    public function testInvalidBulletinIsNotSaved(string $field, string $value): void
    {
        try {
            (new OutageController($this->plugins))->save($this->request([$field => $value] + $this->fields()));
            self::fail('Expected validation to reject ' . $field);
        } catch (ValidationException $error) {
            self::assertArrayHasKey($field, $error->errors());
            self::assertSame(0, Outage::count());
        }
    }

    public function testMaintenanceAppearsBeforeStartAndExpiredEstimateDoesNotResolve(): void
    {
        $controller = new OutageController($this->plugins);
        $controller->save($this->request([
            'severity' => 'maintenance', 'starts_at' => now()->addDay()->format('Y-m-d\TH:i'),
        ] + $this->fields()));
        $controller->save($this->request([
            'severity' => 'degraded', 'estimated_end' => now()->subMinutes(10)->format('Y-m-d\TH:i'),
        ] + $this->fields()));
        $view = (new BulletinWidget($this->plugins))->getView($this->request());
        self::assertCount(2, $view['items']);
        self::assertStringContainsString('Scheduled maintenance', $view->render());
        self::assertStringContainsString('Estimate passed', $view->render());
    }

    public function testAdminHooksAndFormData(): void
    {
        $menu = new PluginMenu();
        $settings = new PluginSettings();
        self::assertTrue($menu->authorize());
        self::assertTrue($settings->authorize());
        self::assertSame(['csr-alerts::menu', ['pluginName' => 'csr-alerts']], $menu->handle('csr-alerts'));
        $data = $settings->handle(['respect_dependencies' => '0']);
        self::assertSame('csr-alerts::settings', $data['content_view']);
        self::assertSame(PluginProvider::VERSION, $data['settings']['version']);
        self::assertFalse($data['settings']['dependencies']['respect_dependencies']);
        self::assertSame('https://buymeacoffee.com/daryl.peterson', $data['settings']['coffeeUrl']);
        $this->allowed = false;
        self::assertFalse($menu->authorize());
        self::assertFalse($settings->authorize());
        foreach (['index', 'history', 'create', 'edit', 'store', 'update', 'resolve'] as $action) {
            $route = $this->app['router']->getRoutes()->getByName('csr.outages.' . $action);
            self::assertContains('can:plugin.admin', $route->middleware());
        }
    }

    public function testDisabledPluginBlocksBulletinManagementAndBothWidgets(): void
    {
        $disabled = $this->createStub(PluginManagerInterface::class);
        $disabled->method('pluginEnabled')->willReturn(false);
        foreach ([new BulletinWidget($disabled), new AlertTotalsController($disabled)] as $widget) {
            self::assertStringContainsString('disabled', $widget->getView($this->request()));
        }
        $this->expectException(NotFoundHttpException::class);
        new OutageController($disabled);
    }

    public function testViewerWithoutAlertAccessCannotReadBulletins(): void
    {
        $this->allowed = false;
        $this->expectException(\Illuminate\Auth\Access\AuthorizationException::class);
        (new BulletinWidget($this->plugins))->getView($this->request());
    }

    public static function filters(): iterable
    {
        yield 'defaults' => [[], 3, true];
        yield 'include children only in totals' => [['respect_dependencies' => '0'], 4, true];
        yield 'show children only in links' => [['hide_unreachable' => '0'], 3, false];
        yield 'both disabled' => [['respect_dependencies' => '0', 'hide_unreachable' => '0'], 4, false];
    }

    #[DataProvider('filters')]
    public function testCityTotalsAndDrillDown(array $settings, int $expected, bool $hide): void
    {
        DB::unprepared(<<<'SQL'
            CREATE TABLE locations (id INTEGER, location TEXT);
            CREATE TABLE devices (device_id INTEGER, location_id INTEGER, status INTEGER, disabled INTEGER);
            CREATE TABLE device_relationships (child_device_id INTEGER, parent_device_id INTEGER);
            CREATE TABLE alert_rules (id INTEGER, disabled INTEGER);
            CREATE TABLE alert_faults (device_id INTEGER, rule_id INTEGER, open INTEGER, state INTEGER);
            INSERT INTO locations VALUES (1,'Carlton, TX 76436'),(2,'Carlton, Texas - West'),(3,'Carlton, MN'),(4,'Unused');
            INSERT INTO devices VALUES (1,1,0,0),(2,2,0,0),(3,3,1,0),(4,2,0,0),(5,1,0,1),(6,NULL,0,0);
            INSERT INTO device_relationships VALUES (2,1),(4,1),(4,3);
            INSERT INTO alert_rules VALUES (1,0),(2,1);
            -- Two faults on the parent (one acknowledged), one unreachable child, one with a live parent.
            INSERT INTO alert_faults VALUES (1,1,1,1),(1,1,1,2),(2,1,1,1),(4,1,1,1);
            -- Disabled device, disabled rule, recovered, closed, no location.
            INSERT INTO alert_faults VALUES (5,1,1,1),(1,2,1,1),(1,1,1,0),(1,1,0,1),(6,1,1,1);
            SQL);
        $this->plugins->method('getSettings')->willReturn($settings);
        $widget = new AlertTotalsController($this->plugins);
        self::assertSame('Alert Totals by Location', $widget->getTitle());
        $view = $widget->getView($this->request());
        $cities = $view['locations'];
        self::assertSame(['CARLTON, MN', 'CARLTON, TX'], $cities->keys()->all());
        self::assertSame(0, $cities['CARLTON, MN']['total']);
        self::assertSame(['eq' => 3], $cities['CARLTON, MN']['filter']);
        self::assertSame($expected, $cities['CARLTON, TX']['total']);
        self::assertSame(['in' => '1,2'], $cities['CARLTON, TX']['filter']);
        self::assertSame($hide ? ['unreachable' => ['eq' => 0]] : [], $view['faultFilters']);
    }
}
