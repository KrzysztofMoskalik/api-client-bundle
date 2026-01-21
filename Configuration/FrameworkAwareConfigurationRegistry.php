<?php

namespace KrzysztofMoskalik\ApiClientBundle\Configuration;

use KrzysztofMoskalik\ApiClient\Configuration\ApiConfiguration;
use KrzysztofMoskalik\ApiClient\Configuration\ConfigurationRegistry;
use KrzysztofMoskalik\ApiClient\Configuration\ResourceConfiguration;
use KrzysztofMoskalik\ApiClientBundle\Auth\AuthFactory;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

class FrameworkAwareConfigurationRegistry extends ConfigurationRegistry
{
    public function __construct(
        AuthFactory $authFactory,
        #[Autowire("api_client.config")]
        array $configuration = []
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

        parent::__construct($apiConfigurations, $resourceConfigurations);
    }
}