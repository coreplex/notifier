<?php

namespace Coreplex\Notifier\Tests;

class ParserTest extends BaseTest
{
    public function testParseReturnsString(): void
    {
        $parser = $this->parser();
        $template = 'hello world';

        $this->assertIsString($parser->parse($template));
    }

    public function testParserReplacesPlaceholders(): void
    {
        $parser = $this->parser();
        $template = '{{ foo }} [if:baz] {{ baz }} [endif]';
        $parsed = $parser->parse($template, [
            'foo' => 'bar',
            'baz' => 'qux',
        ]);

        $this->assertStringContainsString('bar', $parsed);
        $this->assertStringContainsString('qux', $parsed);
    }

    public function testIfStatementsAreRemovedIfReplacementIsNotSet(): void
    {
        $parser = $this->parser();
        $template = '{{ foo }} [if:baz] {{ baz }} [endif]';
        $parsed = $parser->parse($template, [
            'foo' => 'bar',
        ]);

        $this->assertStringContainsString('bar', $parsed);
        $this->assertStringNotContainsString('qux', $parsed);
    }

    public function testEqualToIfStatementIsReplacedIfTrue(): void
    {
        $parser = $this->parser();

        $template = '{{ foo }} [if:baz == \'qux\'] {{ baz }} [endif]';

        $parsed = $parser->parse($template, [
            'foo' => 'bar',
            'baz' => 'qux',
        ]);

        $this->assertStringContainsString('bar', $parsed);
        $this->assertStringContainsString('qux', $parsed);
    }

    public function testEqualToIfStatementIsNotReplacedIfFalse(): void
    {
        $parser = $this->parser();

        $template = '{{ foo }} [if:baz == \'foo\'] {{ baz }} [endif]';

        $parsed = $parser->parse($template, [
            'foo' => 'bar',
            'baz' => 'qux',
        ]);

        $this->assertStringContainsString('bar', $parsed);
        $this->assertStringNotContainsString('qux', $parsed);
    }

    public function testEqualToIfDoesNotEqualStatementIsReplacedIfTrue(): void
    {
        $parser = $this->parser();

        $template = '{{ foo }} [if:baz != \'foo\'] {{ baz }} [endif]';

        $parsed = $parser->parse($template, [
            'foo' => 'bar',
            'baz' => 'qux',
        ]);

        $this->assertStringContainsString('bar', $parsed);
        $this->assertStringContainsString('qux', $parsed);
    }

    public function testEqualToIfDoesNotEqualStatementIsNotReplacedIfFalse(): void
    {
        $parser = $this->parser();

        $template = '{{ foo }} [if:baz != \'qux\'] {{ baz }} [endif]';

        $parsed = $parser->parse($template, [
            'foo' => 'bar',
            'baz' => 'qux',
        ]);

        $this->assertStringContainsString('bar', $parsed);
        $this->assertStringNotContainsString('qux', $parsed);
    }

    public function testEqualToIfGreaterThanStatementIsReplacedIfTrue(): void
    {
        $parser = $this->parser();

        $template = '{{ foo }} [if:baz > 0] {{ baz }} [endif]';

        $parsed = $parser->parse($template, [
            'foo' => 'bar',
            'baz' => 1,
        ]);

        $this->assertStringContainsString('bar', $parsed);
        $this->assertStringContainsString('1', $parsed);
    }

    public function testEqualToIfGreaterThanStatementIsNotReplacedIfFalse(): void
    {
        $parser = $this->parser();

        $template = '{{ foo }} [if:baz > 5] {{ baz }} [endif]';

        $parsed = $parser->parse($template, [
            'foo' => 'bar',
            'baz' => 2,
        ]);

        $this->assertStringContainsString('bar', $parsed);
        $this->assertStringNotContainsString('2', $parsed);
    }

    public function testEqualToIfGreaterThanOrEqualStatementIsReplacedIfTrue(): void
    {
        $parser = $this->parser();

        $template = '{{ foo }} [if:baz >= 1] {{ baz }} [endif]';

        $parsed = $parser->parse($template, [
            'foo' => 'bar',
            'baz' => 1,
        ]);

        $this->assertStringContainsString('bar', $parsed);
        $this->assertStringContainsString('1', $parsed);
    }

    public function testEqualToIfGreaterThanOrEqualStatementIsNotReplacedIfFalse(): void
    {
        $parser = $this->parser();

        $template = '{{ foo }} [if:baz >= 5] {{ baz }} [endif]';

        $parsed = $parser->parse($template, [
            'foo' => 'bar',
            'baz' => 2,
        ]);

        $this->assertStringContainsString('bar', $parsed);
        $this->assertStringNotContainsString('2', $parsed);
    }

    public function testEqualToIfLessThanStatementIsReplacedIfTrue(): void
    {
        $parser = $this->parser();

        $template = '{{ foo }} [if:baz < 2] {{ baz }} [endif]';

        $parsed = $parser->parse($template, [
            'foo' => 'bar',
            'baz' => 1,
        ]);

        $this->assertStringContainsString('bar', $parsed);
        $this->assertStringContainsString('1', $parsed);
    }

    public function testEqualToIfLessThanStatementIsNotReplacedIfFalse(): void
    {
        $parser = $this->parser();

        $template = '{{ foo }} [if:baz < 1] {{ baz }} [endif]';

        $parsed = $parser->parse($template, [
            'foo' => 'bar',
            'baz' => 2,
        ]);

        $this->assertStringContainsString('bar', $parsed);
        $this->assertStringNotContainsString('2', $parsed);
    }

    public function testEqualToIfLessThanOrEqualStatementIsReplacedIfTrue(): void
    {
        $parser = $this->parser();

        $template = '{{ foo }} [if:baz <= 1] {{ baz }} [endif]';

        $parsed = $parser->parse($template, [
            'foo' => 'bar',
            'baz' => 1,
        ]);

        $this->assertStringContainsString('bar', $parsed);
        $this->assertStringContainsString('1', $parsed);
    }

    public function testEqualToIfLessThanOrEqualStatementIsNotReplacedIfFalse(): void
    {
        $parser = $this->parser();

        $template = '{{ foo }} [if:baz <= 1] {{ baz }} [endif]';

        $parsed = $parser->parse($template, [
            'foo' => 'bar',
            'baz' => 2,
        ]);

        $this->assertStringContainsString('bar', $parsed);
        $this->assertStringNotContainsString('2', $parsed);
    }
}
