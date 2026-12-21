<?php

declare(strict_types=1);

namespace PHPArazzo\Symfony;

use Symfony\Component\Config\Definition\Configurator\DefinitionConfigurator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;

final class PHPArazzoBundle extends AbstractBundle
{
    protected string $extensionAlias = 'php_arazzo';

    public function configure(DefinitionConfigurator $definition): void
    {
        $definition->rootNode()
            ->children()
                ->booleanNode('strict_schema_validation')->defaultTrue()->end()
                ->integerNode('retry_ceiling')->defaultValue(10)->end()
                ->integerNode('state_ttl')->defaultValue(86400)->end()
                ->scalarNode('webhook_prefix')->defaultValue('api/arazzo')->end()
            ->end();
    }

    /**
     * @param array<string, mixed> $config
     */
    public function loadExtension(array $config, ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        $container->import('../config/services.php');
    }
}
