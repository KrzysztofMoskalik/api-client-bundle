<?php

namespace KrzysztofMoskalik\ApiClientBundle\DependencyInjection;

use Psr\Http\Client\ClientInterface;
use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

final class Configuration implements ConfigurationInterface
{
    #[\Override]
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('api_client');

        $treeBuilder->getRootNode()
            ->children()
                ->arrayNode('global')
                    ->children()
                        ->scalarNode('client')->end()
                    ->end()
                ->end()
                ->arrayNode('api')
                    ->useAttributeAsKey('name')
                    ->arrayPrototype()
                        ->children()
                            ->scalarNode('baseUrl')
                                ->isRequired()
                                ->cannotBeEmpty()
                            ->end()
                        ->arrayNode('auth')
                            ->children()
                                ->scalarNode('method')->isRequired()->end()
                                ->scalarNode('username')->end()
                                ->scalarNode('password')->end()
                                ->scalarNode('token')->end()
                                ->scalarNode('header')->end()
                            ->end()
                        ->end()
                        ->arrayNode('extraHeaders')
                            ->useAttributeAsKey('name')
                            ->scalarPrototype()->end()
                            ->defaultValue([])
                        ->end()
                    ->end()
                ->end()
            ->end()
            ->arrayNode('resources')
                ->useAttributeAsKey('name')
                ->arrayPrototype()
                    ->children()
                        ->scalarNode('path')
                            ->isRequired()
                            ->cannotBeEmpty()
                        ->end()
                        ->scalarNode('model')
                            ->isRequired()
                            ->cannotBeEmpty()
                        ->end()
                        ->scalarNode('api')
                            ->isRequired()
                            ->cannotBeEmpty()
                        ->end()
                        ->arrayNode('endpoints')
                            ->useAttributeAsKey('name')
                            ->arrayPrototype()
                                ->children()
                                    ->scalarNode('requestDataPath')->end()
                                    ->scalarNode('responseDataPath')->end()
                                    ->scalarNode('type')->isRequired();

        return $treeBuilder;
    }
}
