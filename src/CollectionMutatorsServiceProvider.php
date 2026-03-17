<?php

namespace Centamiv\CollectionMutators;

use Illuminate\Support\Collection;
use Illuminate\Support\ServiceProvider;

class CollectionMutatorsServiceProvider extends ServiceProvider
{
    public function boot()
    {
        Collection::macro('updateWhere', function (array $where, array $update) {
            return $this->map(function ($item) use ($where, $update) {
                $matches = true;

                foreach ($where as $key => $value) {
                    if (data_get($item, $key) !== $value) {
                        $matches = false;
                        break;
                    }
                }

                if ($matches) {
                    $updatedItem = is_array($item) ? $item : (is_object($item) ? clone $item : $item);

                    foreach ($update as $key => $value) {
                        data_set($updatedItem, $key, $value);
                    }

                    return $updatedItem;
                }

                return $item;
            });
        });
    }
}
