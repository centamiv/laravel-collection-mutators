<?php

namespace Centamiv\CollectionMutators;

use Illuminate\Support\Arr;
use Illuminate\Support\ServiceProvider;

class ArrMutatorsServiceProvider extends ServiceProvider
{
    public function boot()
    {
        Arr::macro('updateWhere', function ($array, array $where, array $update) {
            $results = [];

            foreach ($array as $key => $item) {
                $matches = true;

                foreach ($where as $whereKey => $whereValue) {
                    if (data_get($item, $whereKey) !== $whereValue) {
                        $matches = false;
                        break;
                    }
                }

                if ($matches) {
                    $updatedItem = is_array($item) ? $item : clone $item;

                    foreach ($update as $updateKey => $updateValue) {
                        data_set($updatedItem, $updateKey, $updateValue);
                    }

                    $results[$key] = $updatedItem;
                } else {
                    $results[$key] = $item;
                }
            }

            return $results;
        });
    }
}
