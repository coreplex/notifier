<?php

namespace Coreplex\Notifier\Tests;

use Coreplex\Core\Session\Native;
use Coreplex\Notifier\Notifier;
use Coreplex\Notifier\Parser;
use PHPUnit\Framework\TestCase;

abstract class BaseTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $_SESSION = [];
    }

    /**
     * Get a notifier instance.
     *
     * @return Notifier
     */
    protected function notifier()
    {
        return new Notifier($this->parser(), $this->session(), $this->config());
    }

    /**
     * Get a template parser instance.
     *
     * @return Parser
     */
    protected function parser()
    {
        return new Parser;
    }

    /**
     * Get a session instance.
     *
     * @return Native
     */
    protected function session()
    {
        return new Native($this->coreConfig()['session']);
    }

    /**
     * Get the package config.
     *
     * @return array
     */
    protected function config()
    {
        return require __DIR__.'/../config/notifier.php';
    }

    /**
     * Get the package config.
     *
     * @return array
     */
    protected function coreConfig()
    {
        return require __DIR__.'/../vendor/coreplex/core/config/coreplex.php';
    }
}
