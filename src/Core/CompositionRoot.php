<?php

declare(strict_types=1);

namespace App\Core;

use App\Controllers\ArticleDetailController;
use App\Controllers\CategoryPageController;
use App\Controllers\HomePageController;
use App\Controllers\HealthController;
use App\Repositories\ArticleDetailRepository;
use App\Repositories\HomePageRepository;
use App\Repositories\CategoryPageRepository;
use App\Services\ArticleDetailService;
use App\Services\CategoryPageService;
use App\Services\HomePageService;
use FastRoute\RouteCollector;
use Monolog\Handler\StreamHandler;
use Monolog\Logger;
use PDO;
use Psr\Log\LoggerInterface;
use RuntimeException;
use Smarty\Smarty;

use function FastRoute\simpleDispatcher;

final readonly class CompositionRoot
{
    public function __construct(private string $projectRoot)
    {
    }

    public function createDatabaseConnection(): PDO
    {
        Environment::load($this->projectRoot);

        $environment = Environment::getString('APP_ENV', 'development');
        $databasePrefix = $environment === 'testing' ? 'DB_TEST_' : 'DB_';

        $connectionFactory = new PdoConnectionFactory(
            host: Environment::getString('DB_HOST', '127.0.0.1'),
            database: Environment::getString($databasePrefix . 'DATABASE'),
            username: Environment::getString($databasePrefix . 'USERNAME'),
            password: Environment::getString($databasePrefix . 'PASSWORD'),
            port: (int) Environment::getString('DB_CONNECTION_PORT', '3306'),
        );

        return $connectionFactory->create();
    }

    public function createLogger(): LoggerInterface
    {
        $logger = new Logger('catalog');
        $logger->pushHandler(new StreamHandler('php://stderr', Logger::DEBUG));

        return $logger;
    }

    public function createTemplateRenderer(): TemplateRenderer
    {
        $runtimeDirectory = rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR) . '/catalog/smarty';
        $compileDirectory = $runtimeDirectory . '/compiled';
        $cacheDirectory = $runtimeDirectory . '/cache';

        $this->ensureDirectory($compileDirectory);
        $this->ensureDirectory($cacheDirectory);

        $smarty = new Smarty();
        $smarty->setTemplateDir($this->projectRoot . '/templates');
        $smarty->setCompileDir($compileDirectory);
        $smarty->setCacheDir($cacheDirectory);
        $smarty->escape_html = true;

        return new TemplateRenderer($smarty);
    }

    public function createRouter(ErrorHandler $errorHandler): Router
    {
        $templateRenderer = $this->createTemplateRenderer();
        $healthController = new HealthController($templateRenderer);
        $databaseConnection = $this->createDatabaseConnection();
        $homePageController = new HomePageController(
            new HomePageService(new HomePageRepository($databaseConnection)),
            $templateRenderer,
        );
        $categoryPageController = new CategoryPageController(
            new CategoryPageService(new CategoryPageRepository($databaseConnection)),
            $templateRenderer,
            $errorHandler,
        );
        $articleDetailController = new ArticleDetailController(
            new ArticleDetailService(new ArticleDetailRepository($databaseConnection)),
            $templateRenderer,
            $errorHandler,
        );

        $dispatcher = simpleDispatcher(
            static function (RouteCollector $routes) use (
                $healthController,
                $homePageController,
                $categoryPageController,
                $articleDetailController,
            ): void {
                $routes->get('/', $homePageController);
                $routes->get('/categories/{categoryId:\\d+}', $categoryPageController);
                $routes->get('/articles/{articleId:\\d+}', $articleDetailController);
                $routes->get('/health', [$healthController, '__invoke']);
            },
        );

        return new Router($dispatcher, $errorHandler);
    }

    private function ensureDirectory(string $path): void
    {
        if (!is_dir($path) && !mkdir($path, 0770, true) && !is_dir($path)) {
            throw new RuntimeException(sprintf('Unable to create runtime directory "%s".', $path));
        }
    }
}
