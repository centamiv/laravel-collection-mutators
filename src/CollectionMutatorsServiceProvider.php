<?php

namespace Centamiv\CollectionMutators;

use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\ServiceProvider;

class CollectionMutatorsServiceProvider extends ServiceProvider
{
    public function boot()
    {
        Collection::macro('updateWhere', function (array $where, array $update) {
            return new static(Arr::updateWhere($this->items, $where, $update));
        });

        Collection::macro('deleteWhere', function (array $where) {
            return new static(Arr::deleteWhere($this->items, $where));
        });

        Collection::macro('upsertWhere', function (array $where, array $values) {
            return new static(Arr::upsertWhere($this->items, $where, $values));
        });

        Collection::macro('toggleWhere', function (array $where, string $booleanField) {
            return $this->map(function ($item) use ($where, $booleanField) {
                $matches = true;
                foreach ($where as $key => $value) {
                    if (data_get($item, $key) !== $value) {
                        $matches = false;
                        break;
                    }
                }

                if ($matches) {
                    $updatedItem = is_array($item) ? $item : (is_object($item) ? clone $item : $item);
                    data_set($updatedItem, $booleanField, !data_get($item, $booleanField));
                    return $updatedItem;
                }

                return $item;
            });
        });

        Collection::macro('insertAfterKey', function ($targetKey, $value, $newKey = null) {
            return new static(Arr::insertAfterKey($this->items, $targetKey, $value, $newKey));
        });

        Collection::macro('insertBeforeKey', function ($targetKey, $value, $newKey = null) {
            return new static(Arr::insertBeforeKey($this->items, $targetKey, $value, $newKey));
        });
    }
}
