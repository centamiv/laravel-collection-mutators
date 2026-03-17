<?php

namespace Centamiv\CollectionMutators\Tests;

use Centamiv\CollectionMutators\ArrMutatorsServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;
use Centamiv\CollectionMutators\CollectionMutatorsServiceProvider;
use Centamiv\CollectionMutators\LazyCollectionMutatorsServiceProvider;

class TestCase extends Orchestra
{
    protected function getPackageProviders($app)
    {
        return [
            ArrMutatorsServiceProvider::class,
            CollectionMutatorsServiceProvider::class,
            LazyCollectionMutatorsServiceProvider::class,
        ];
    }
}