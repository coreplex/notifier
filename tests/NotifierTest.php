<?php

namespace Coreplex\Notifier\Tests;

class NotifierTest extends BaseTest
{
    public function testNotifierImplementsContract(): void
    {
        $notifier = $this->notifier();

        $this->assertInstanceOf('Coreplex\\Notifier\\Contracts\\Notifier', $notifier);
    }

    public function testNotifyMethodReturnsNotifier(): void
    {
        $notifier = $this->notifier();

        $this->assertInstanceOf('Coreplex\\Notifier\\Contracts\\Notifier', $notifier->notify('info'));
    }

    public function testNotificationLevelCanBeCalledDynamically(): void
    {
        $notifier = $this->notifier();

        $this->assertInstanceOf('Coreplex\\Notifier\\Contracts\\Notifier', $notifier->info());
    }

    public function testCallingNonExistantNotificationLevelThrowsException(): void
    {
        $this->expectException('Coreplex\\Notifier\\Exceptions\\LevelNotSetException');

        $notifier = $this->notifier();

        $notifier->notify('fooBar');
    }

    public function testRenderDoesNotFailIfNoNotificationsHaveBeenSet(): void
    {
        $notifier = $this->notifier();

        $this->assertEquals('', $notifier->render());
    }

    public function testRenderingNotificationsWithoutDynamicData(): void
    {
        $notifier = $this->notifier()->notify('info');

        $this->assertIsString($notifier->render());
    }

    public function testRenderWrapsNotificationsInScriptTags(): void
    {
        $notifier = $this->notifier()->notify('info');

        $this->assertStringContainsString('script', $notifier->render());
    }

    public function testDynamicDataGetsAddedToTemplate(): void
    {
        $notifier = $this->notifier()->notify('info', ['title' => 'foo']);

        $this->assertStringContainsString('foo', $notifier->render());
    }

    public function testDriverReturnsTheNotifier(): void
    {
        $notifier = $this->notifier();

        $this->assertInstanceOf('Coreplex\\Notifier\\Contracts\\Notifier', $notifier->driver('alertify'));
    }

    public function testExceptionIsThrownWhenAccessingUnRegisteredNotifier(): void
    {
        $this->expectException('Coreplex\\Notifier\\Exceptions\\NotifierNotSetException');

        $notifier = $this->notifier();

        $notifier->driver('fooBar');
    }

    public function testStylesReturnsString(): void
    {
        $notifier = $this->notifier();

        $this->assertIsString($notifier->styles());
    }

    public function testScriptsReturnsString(): void
    {
        $notifier = $this->notifier();

        $this->assertIsString($notifier->scripts());
    }
}
