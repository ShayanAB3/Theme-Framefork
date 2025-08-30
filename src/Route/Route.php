<?php 
namespace Wordpress\ThemeHeadlessMvc\Route;

use Wordpress\ThemeHeadlessMvc\Container\Container;
use Wordpress\ThemeHeadlessMvc\Controller\Controller;
use Wordpress\ThemeHeadlessMvc\Middleware\Middleware;
use Wordpress\ThemeHeadlessMvc\Route\Helper\TryCatch;
use Wordpress\ThemeHeadlessMvc\Route\Traits\RouteMiddleware;
use Wordpress\ThemeHeadlessMvc\Validate\FormRequest\FormRequest;


/**
 * Class Route
 *
 * @method Route get(string $path,Controller $controller,string $action)
 * @method Route post(string $path,Controller $controller,string $action)
 * @method Route put(string $path,Controller $controller,string $action)
 * @method Route patch(string $path,Controller $controller,string $action)
 * @method Route delete(string $path,Controller $controller,string $action)
 */
class Route{

    use RouteMiddleware;

    protected Routes $routes;
    protected array $currentArguments;

    public function __construct(Routes $routes){
        $this->routes = $routes;
    }

    protected function getRules(Controller | Middleware $controller,string $action) : array{
        ["args" => $args] = Container::getInstance()->getReflectorAndArgs([$controller,$action]);
        $filtered = array_filter($args,fn($item) => $item instanceof FormRequest);
        return $filtered ? reset($filtered)->rules() : [];
    }   

    public function __call($name, $arguments) : Route{
        [$path, $controller, $action] = $arguments;
        
        $rules = $this->getRules($controller,$action);

        $this->routes->set(strtoupper($name), $path, function($request) use ($controller,$action) {
            Container::getInstance()->bind(FormRequest::class, function(Container $container,string $className) use ($request){
                $formRequest = new $className();
                $formRequest->setRequest($request);
                return $formRequest;
            });
            $controller = Container::getInstance()->make($controller::class);
            ["reflector" => $reflector,"args" => $args, "callback" => $callback] = Container::getInstance()->getReflectorAndArgs([$controller,$action]);
            
            return TryCatch::run(function() use ($args,$reflector,$callback){
                return Container::getInstance()->call($reflector,$args,$callback);
            });
        },$rules);

        $this->currentArguments = $arguments;

        return $this;
    }
}