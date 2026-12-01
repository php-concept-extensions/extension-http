<?php declare(strict_types=1);

namespace Concept\Extensions\Http\Routing;

use Concept\Core\Http\Contracts\RouteInterceptorInterface;
use Concept\Extensions\Http\Requests\RequestAttribute;
use League\Route\Route;
use Psr\Http\Message\ServerRequestInterface;

/**
 * Puts the matched route name on the request so helpers can read it from RequestContext.
 */
final class CaptureRouteNameInterceptor implements RouteInterceptorInterface
{
    public function intercept(Route $route, ServerRequestInterface $request): ServerRequestInterface
    {
        $name = $route->getName();
        if ($name === null || $name === '') {
            return $request;
        }

        return $request->withAttribute(RequestAttribute::ROUTE_NAME, $name);
    }
}
