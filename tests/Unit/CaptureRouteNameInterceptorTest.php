<?php declare(strict_types=1);

namespace Tests\Unit;

use Concept\Extensions\Http\Requests\RequestAttribute;
use Concept\Extensions\Http\Routing\CaptureRouteNameInterceptor;
use Laminas\Diactoros\ServerRequest;
use League\Route\Route;
use PHPUnit\Framework\TestCase;

final class CaptureRouteNameInterceptorTest extends TestCase
{
    public function testSetsRouteNameAttributeWhenPresent(): void
    {
        $route = new Route('GET', '/users/{id}', static fn(): null => null);
        $route->setName('users.show');

        $request = (new CaptureRouteNameInterceptor())->intercept($route, new ServerRequest());

        $this->assertSame('users.show', $request->getAttribute(RequestAttribute::ROUTE_NAME));
    }

    public function testLeavesRequestUntouchedWhenRouteHasNoName(): void
    {
        $route = new Route('GET', '/users/{id}', static fn(): null => null);
        $original = new ServerRequest();

        $request = (new CaptureRouteNameInterceptor())->intercept($route, $original);

        $this->assertNull($request->getAttribute(RequestAttribute::ROUTE_NAME));
        $this->assertSame($original, $request);
    }
}
