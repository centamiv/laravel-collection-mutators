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

        LazyCollection::macro('deleteWhere', function (array $where) {
            return $this->reject(function ($item) use ($where) {
                foreach ($where as $key => $value) {
                    if (data_get($item, $key) !== $value) {
                        return false;
                    }
                }
                return true;
            });
        });

        LazyCollection::macro('upsertWhere', function (array $where, array $values) {
            return new static(function () use ($where, $values) {
                $found = false;
                foreach ($this as $key => $item) {
                    $matches = true;
                    foreach ($where as $whereKey => $value) {
                        if (data_get($item, $whereKey) !== $value) {
                            $matches = false;
                            break;
                        }
                    }

                    if ($matches) {
                        $found = true;
                        $updatedItem = is_array($item) ? $item : (is_object($item) ? clone $item : $item);
                        foreach ($values as $updateKey => $value) {
                            data_set($updatedItem, $updateKey, $value);
                        }
                        yield $key => $updatedItem;
                    } else {
                        yield $key => $item;
                    }
                }

                if (!$found) {
                    $newItem = $where;
                    foreach ($values as $key => $value) {
                        data_set($newItem, $key, $value);
                    }
                    yield $newItem;
                }
            });
        });

        LazyCollection::macro('toggleWhere', function (array $where, string $booleanField) {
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

        LazyCollection::macro('insertAfterKey', function ($targetKey, $value, $newKey = null) {
            return new static(function () use ($targetKey, $value, $newKey) {
                $found = false;
                foreach ($this as $key => $item) {
                    yield $key => $item;
                    if ($key === $targetKey) {
                        $found = true;
                        if ($newKey !== null) {
                            yield $newKey => $value;
                        } else {
                            yield $value;
                        }
                    }
                }

                if (!$found) {
                    if ($newKey !== null) {
                        yield $newKey => $value;
                    } else {
                        yield $value;
                    }
                }
            });
        });

        LazyCollection::macro('insertBeforeKey', function ($targetKey, $value, $newKey = null) {
            return new static(function () use ($targetKey, $value, $newKey) {
                $found = false;
                foreach ($this as $key => $item) {
                    if ($key === $targetKey) {
                        $found = true;
                        if ($newKey !== null) {
                            yield $newKey => $value;
                        } else {
                            yield $value;
                        }
                    }
                    yield $key => $item;
                }

                if (!$found) {
                    if ($newKey !== null) {
                        yield $newKey => $value;
                    } else {
                        yield $value;
                    }
                }
            });
        });
    }
}
