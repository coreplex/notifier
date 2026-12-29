<?php

namespace Coreplex\Notifier\Tests;

class NativeSessionTest extends BaseTest
{
    public function testSessionHasValue(): void
    {
        $session = $this->session();
        $session->put('foo', 'bar');

        $this->assertEquals(true, $session->has('foo'));
    }

    public function testValueCanBeRetrievedFromSession(): void
    {
        $session = $this->session();
        $session->put('foo', 'bar');

        $this->assertEquals('bar', $session->get('foo'));
    }

    public function testValueCanBeStoredInSession(): void
    {
        $session = $this->session();
        $session->put('foo', 'bar');

        $this->assertEquals(true, $session->has('foo'));
    }

    public function testValueCanBeRemovedFromSession(): void
    {
        $session = $this->session();
        $session->put('foo', 'bar');
        $session->forget('foo');

        $this->assertEquals(false, $session->has('foo'));
    }

    public function testValueCanBeFlashedToSession(): void
    {
        $session = $this->session();
        $session->flash('foo', 'bar');

        $this->assertEquals(true, $session->has('flash'));
    }
}
