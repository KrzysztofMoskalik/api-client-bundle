<?php

namespace KrzysztofMoskalik\ApiClientBundle;

use KrzysztofMoskalik\ApiClient\Client;
use KrzysztofMoskalik\ApiClient\Contract\ConfigurationRegistryInterface;
use KrzysztofMoskalik\ApiClient\Contract\RepositoryRegistryInterface;
use Symfony\Component\Serializer\SerializerInterface;

class FrameworkAwareClient extends Client
{
    public function __construct(
        readonly ?SerializerInterface            $serializer = null,
        readonly ?ConfigurationRegistryInterface $configurationRegistry = null,
        readonly ?RepositoryRegistryInterface    $repositoryRegistry = null,
    ) {
        parent::__construct(
            serializer: $serializer,
            configurationRegistry: $configurationRegistry,
            repositoryRegistry: $repositoryRegistry
        );
    }
}