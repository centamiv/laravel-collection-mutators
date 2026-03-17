<?php

namespace Centamiv\CollectionMutators;

use Illuminate\Support\LazyCollection;
use Illuminate\Support\ServiceProvider;

class LazyCollectionMutatorsServiceProvider extends ServiceProvider
{
    public function boot()
    {
        LazyCollection::macro('updateWhere', function (array $where, array $update) {
            return new static(function () use ($where, $update) {
                foreach ($this as $key => $item) {
                    $matches = true;

                    foreach ($where as $whereKey => $value) {
                        if (data_get($item, $whereKey) !== $value) {
                            $matches = false;
                            break;
                        }
                    }

                    if ($matches) {
                        $updatedItem = is_array($item) ? $item : (is_object($item) ? clone $item : $item);

                        foreach ($update as $updateKey => $value) {
                            data_set($updatedItem, $updateKey, $value);
                        }

                        yield $key => $updatedItem;
                    } else {
                        yield $key => $item;
                    }
                }
            });
        });
    }
}
