<?php

namespace KrzysztofMoskalik\ApiClientBundle\Configuration;

use KrzysztofMoskalik\ApiClient\Configuration\ApiConfiguration;
use KrzysztofMoskalik\ApiClient\Configuration\ConfigurationRegistry;
use KrzysztofMoskalik\ApiClient\Configuration\GlobalConfiguration;
use KrzysztofMoskalik\ApiClient\Configuration\ResourceConfiguration;
use KrzysztofMoskalik\ApiClientBundle\Auth\AuthFactory;
use Psr\Http\Client\ClientInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

class FrameworkAwareConfigurationRegistry extends ConfigurationRegistry
{
    public function __construct(
        AuthFactory $authFactory,
        #[Autowire]
        ClientInterface $httpClient,
        #[Autowire("api_client.config")]
        array $configuration = [],
    ) {
        $apiConfigurations = [];
        $resourceConfigurations = [];

        foreach ($configuration['api'] as $apiName => $apiConfiguration) {
            $auth = $authFactory->getAuth($apiConfiguration);
            $apiConfigurations[] = ApiConfiguration::fromArray(
                array_merge($apiConfiguration, ['name' => $apiName, 'auth' => $auth])
            );
        }

        foreach ($configuration['resources'] as $resourceName => $resourceConfiguration) {
            $resourceConfigurations[] = ResourceConfiguration::fromArray(
                array_merge($resourceConfiguration, ['name' => $resourceName])
            );
        }

        if (!isset($configuration['global'])) {
            $configuration['global'] = [];
        }

        if (!isset($configuration['global']['client'])) {
            $configuration['global']['client'] = $httpClient;
        }

        $globalConfiguration = GlobalConfiguration::fromArray($configuration['global']);

        parent::__construct($apiConfigurations, $resourceConfigurations, $globalConfiguration);
    }
}