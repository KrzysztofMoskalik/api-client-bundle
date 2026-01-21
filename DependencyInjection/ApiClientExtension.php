<?php

namespace KrzysztofMoskalik\ApiClientBundle\DependencyInjection;

use KrzysztofMoskalik\ApiClient\Client;
use KrzysztofMoskalik\ApiClient\Contract\AuthInterface;
use KrzysztofMoskalik\ApiClient\Contract\ConfigurationRegistryInterface;
use KrzysztofMoskalik\ApiClient\Contract\RepositoryInterface;
use KrzysztofMoskalik\ApiClient\Contract\RepositoryRegistryInterface;
use KrzysztofMoskalik\ApiClientBundle\Configuration\FrameworkAwareConfigurationRegistry;
use KrzysztofMoskalik\ApiClientBundle\FrameworkAwareClient;
use KrzysztofMoskalik\ApiClientBundle\Repository\FrameworkAwareRepositoryRegistry;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Loader\YamlFileLoader;

final class ApiClientExtension extends Extension
{
    #[\Override]
    public function load(array $configs, ContainerBuilder $container): void
    {
        $configuration = new Configuration();
        $config = $this->processConfiguration($configuration, $configs);

        $container->setParameter('api_client.config', $config);

        $container->setParameter('api_client.apis', $config['api']);
        $container->setParameter('api_client.resources', $config['resources']);

        $container->registerForAutoconfiguration(AuthInterface::class)->addTag('api_client.auth');
        $container->registerForAutoconfiguration(RepositoryInterface::class)->addTag('api_client.repository');

        $container->setAlias(
            ConfigurationRegistryInterface::class,
            FrameworkAwareConfigurationRegistry::class
        );

        $container->setAlias(
            RepositoryRegistryInterface::class,
            FrameworkAwareRepositoryRegistry::class
        );

        $container->setAlias(
            Client::class,
            FrameworkAwareClient::class
        );

        $loader = new YamlFileLoader(
            $container,
            new FileLocator(__DIR__ . '/../Resources/config')
        );

        $loader->load('services.yaml');
    }
}
