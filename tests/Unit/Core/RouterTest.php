<?php
/**
 * Router Unit Tests - EnglishDoAn QA Automation
 */

class RouterTest extends TestCase
{
    private Router $router;

    public function setUp(): void
    {
        parent::setUp();
        $this->router = new Router();
    }

    public function testRegisterAndMatchGetRoute(): void
    {
        $this->router->get('courses', 'CourseController', 'index');
        
        $ref = new ReflectionClass($this->router);
        $prop = $ref->getProperty('routes');
        $prop->setAccessible(true);
        $routes = $prop->getValue($this->router);

        $this->assertCount(1, $routes);
        $this->assertEquals('GET', $routes[0][0]);
        $this->assertEquals('courses', $routes[0][1]);
        $this->assertEquals('CourseController', $routes[0][2]);
        $this->assertEquals('index', $routes[0][3]);
    }

    public function testRouteParameterPattern(): void
    {
        $this->router->get('courses/{id}', 'CourseController', 'show');

        $ref = new ReflectionClass($this->router);
        $prop = $ref->getProperty('routes');
        $prop->setAccessible(true);
        $routes = $prop->getValue($this->router);

        $this->assertCount(1, $routes);
        $pattern = '#^' . preg_replace('/\{[^}]+\}/', '([^/]+)', $routes[0][1]) . '$#';
        
        $this->assertEquals(1, preg_match($pattern, 'courses/123', $matches));
        $this->assertEquals('123', $matches[1]);
    }

    public function testHttpMethodMatching(): void
    {
        $this->router->post('api/submit', 'SupportController', 'submit');
        $this->router->get('api/submit', 'SupportController', 'form');

        $ref = new ReflectionClass($this->router);
        $prop = $ref->getProperty('routes');
        $prop->setAccessible(true);
        $routes = $prop->getValue($this->router);

        $this->assertCount(2, $routes);
        $this->assertEquals('POST', $routes[0][0]);
        $this->assertEquals('GET', $routes[1][0]);
    }

    public function testAnyMethodRoute(): void
    {
        $this->router->any('profile', 'ProfileController', 'index');

        $ref = new ReflectionClass($this->router);
        $prop = $ref->getProperty('routes');
        $prop->setAccessible(true);
        $routes = $prop->getValue($this->router);

        $this->assertCount(2, $routes);
        $this->assertEquals('GET', $routes[0][0]);
        $this->assertEquals('POST', $routes[1][0]);
    }
}
