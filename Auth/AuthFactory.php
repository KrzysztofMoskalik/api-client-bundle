<?php

namespace KrzysztofMoskalik\ApiClientBundle\Auth;

use KrzysztofMoskalik\ApiClient\Contract\AuthInterface;
use Symfony\Component\DependencyInjection\Attribute\AutowireIterator;

readonly class AuthFactory
{
    public function __construct(
        #[AutowireIterator('api_client.auth')]
        private iterable $taggedAuths
    ) {}

    public function getAuth(array $configuration): AuthInterface
    {
        foreach ($this->taggedAuths as $auth) {
            if ($auth->supports($configuration['method'])) {
                $auth->configuration = $configuration;
                return $auth;
            }
        }

        throw new \Exception("No auth for method " . $configuration['method']);
    }
}