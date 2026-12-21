<?php

declare(strict_types=1);

namespace PHPArazzo\Symfony\Tests;

use PHPArazzo\Symfony\PHPArazzoBundle;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\ExtensionInterface;

final class BundleTest extends TestCase
{
    public function testBundleRegistersPhpArazzoExtensionAlias(): void
    {
        $bundle = new PHPArazzoBundle();
        $extension = $bundle->getContainerExtension();

        self::assertInstanceOf(ExtensionInterface::class, $extension);
        self::assertSame('php_arazzo', $extension->getAlias());
    }

    public function testExtensionLoadsServicesWithoutError(): void
    {
        $bundle = new PHPArazzoBundle();
        $extension = $bundle->getContainerExtension();
        self::assertInstanceOf(ExtensionInterface::class, $extension);

        $container = new ContainerBuilder();
        $extension->load([], $container);

        self::assertSame('symfony:arazzo:state:', $container->getParameter('php_arazzo.state_key_prefix'));
    }
}
