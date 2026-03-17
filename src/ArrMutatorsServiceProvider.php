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
                    $updatedItem = is_array($item) ? $item : (is_object($item) ? clone $item : $item);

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

        Arr::macro('deleteWhere', function ($array, array $where) {
            $results = [];

            foreach ($array as $key => $item) {
                $matches = true;

                foreach ($where as $whereKey => $whereValue) {
                    if (data_get($item, $whereKey) !== $whereValue) {
                        $matches = false;
                        break;
                    }
                }

                if (!$matches) {
                    $results[$key] = $item;
                }
            }

            return $results;
        });

        Arr::macro('upsertWhere', function ($array, array $where, array $values) {
            $found = false;
            $results = Arr::updateWhere($array, $where, $values);

            foreach ($array as $item) {
                $matches = true;
                foreach ($where as $whereKey => $whereValue) {
                    if (data_get($item, $whereKey) !== $whereValue) {
                        $matches = false;
                        break;
                    }
                }
                if ($matches) {
                    $found = true;
                    break;
                }
            }

            if (!$found) {
                $newItem = $where;
                foreach ($values as $key => $value) {
                    data_set($newItem, $key, $value);
                }
                $results[] = $newItem;
            }

            return $results;
        });

        Arr::macro('toggleWhere', function ($array, array $where, string $booleanField) {
            return Arr::macro('updateWhere')($array, $where, [
                $booleanField => function ($item) use ($booleanField) {
                    return !data_get($item, $booleanField);
                }
            ]);
        });

        Arr::macro('insertAfterKey', function ($array, $targetKey, $value, $newKey = null) {
            $keys = array_keys($array);
            $index = array_search($targetKey, $keys);

            if ($index === false) {
                if ($newKey !== null) {
                    $array[$newKey] = $value;
                } else {
                    $array[] = $value;
                }
                return $array;
            }

            $offset = $index + 1;
            $newElement = $newKey !== null ? [$newKey => $value] : [$value];

            return array_slice($array, 0, $offset, true) +
                $newElement +
                array_slice($array, $offset, null, true);
        });

        Arr::macro('insertBeforeKey', function ($array, $targetKey, $value, $newKey = null) {
            $keys = array_keys($array);
            $index = array_search($targetKey, $keys);

            if ($index === false) {
                if ($newKey !== null) {
                    $array[$newKey] = $value;
                } else {
                    $array[] = $value;
                }
                return $array;
            }

            $offset = $index;
            $newElement = $newKey !== null ? [$newKey => $value] : [$value];

            return array_slice($array, 0, $offset, true) +
                $newElement +
                array_slice($array, $offset, null, true);
        });
    }
}
