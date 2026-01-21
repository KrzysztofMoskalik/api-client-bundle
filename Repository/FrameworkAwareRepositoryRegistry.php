<?php

namespace KrzysztofMoskalik\ApiClientBundle\Repository;

use KrzysztofMoskalik\ApiClient\Repository\RepositoryRegistry;
use Symfony\Component\DependencyInjection\Attribute\AutowireIterator;

class FrameworkAwareRepositoryRegistry extends RepositoryRegistry
{
    public function __construct(
        #[AutowireIterator('api_client.repository')]
        readonly iterable $taggedRepositories,
    ) {
        $repositories = iterator_to_array($taggedRepositories);

        parent::__construct($repositories);
    }
}