# Laravel Collection Mutators

Add an `updateWhere` mutator to Laravel Collections and Arrays.

This package lets you update matching items in a fluent, immutable way while keeping the original data structure untouched.

## Features

- Supports `Collection`, `LazyCollection` and `Arr`
- Supports nested keys with dot notation
- Keeps the original collection or array unchanged

## Requirements

- PHP 8.1+
- Laravel Support 10, 11, or 12

## Installation

Install the package with Composer:

```bash
composer require centamiv/laravel-collection-mutators
```

Laravel package discovery will register the service providers automatically.

If you have disabled package discovery, register these providers manually:

```php
Centamiv\CollectionMutators\ArrMutatorsServiceProvider::class,
Centamiv\CollectionMutators\CollectionMutatorsServiceProvider::class,
Centamiv\CollectionMutators\LazyCollectionMutatorsServiceProvider::class,
```

## Usage

### `Collection::updateWhere()`

Update all items that match the given conditions and return a new collection.

```php
use Illuminate\Support\Collection;

$users = collect([
    ['id' => 1, 'name' => 'Taylor', 'active' => false],
    ['id' => 2, 'name' => 'Abigail', 'active' => true],
]);

$updated = $users->updateWhere(
    ['id' => 1],
    ['active' => true, 'name' => 'Otwell']
);

$updated->all();
// [
//     ['id' => 1, 'name' => 'Otwell', 'active' => true],
//     ['id' => 2, 'name' => 'Abigail', 'active' => true],
// ]

$users->all();
// Original collection is unchanged
```

### Multiple conditions

All conditions in the `where` array must match.

```php
$result = $users->updateWhere(
    ['role' => 'developer', 'active' => true],
    ['role' => 'manager']
);
```

### Dot notation for nested data

You can match and update nested values using dot notation.

```php
$items = collect([
    ['id' => 1, 'settings' => ['theme' => 'light', 'notifications' => true]],
    ['id' => 2, 'settings' => ['theme' => 'dark', 'notifications' => false]],
]);

$updated = $items->updateWhere(
    ['id' => 1],
    ['settings.theme' => 'dark']
);
```

### Object items are cloned

When a matching item is an object, the package clones it before applying updates.

```php
$user = (object) ['id' => 1, 'name' => 'Taylor'];

$updated = collect([$user])->updateWhere(
    ['id' => 1],
    ['name' => 'Otwell']
);

$user->name; // Taylor
$updated->first()->name; // Otwell
```

### `LazyCollection::updateWhere()`

The lazy version keeps the pipeline lazy and returns a new `LazyCollection`.

```php
use Illuminate\Support\LazyCollection;

$users = LazyCollection::make(function () {
    yield ['id' => 1, 'name' => 'Taylor', 'active' => false];
    yield ['id' => 2, 'name' => 'Abigail', 'active' => true];
});

$updated = $users->updateWhere(
    ['id' => 1],
    ['active' => true, 'name' => 'Otwell']
);

$results = $updated->all();
```

### `Arr::updateWhere()`

Use the same API for plain arrays through Laravel's `Arr` helper.

```php
use Illuminate\Support\Arr;

$users = [
    ['id' => 1, 'name' => 'Taylor', 'role' => 'developer'],
    ['id' => 2, 'name' => 'Abigail', 'role' => 'developer'],
];

$result = Arr::updateWhere(
    $users,
    ['id' => 1],
    ['name' => 'Otwell']
);
```

## Method signature

### Collection / LazyCollection

```php
updateWhere(array $where, array $update)
```

### Arr

```php
Arr::updateWhere(array $array, array $where, array $update)
```

## Testing

Run the test suite with:

```bash
./vendor/bin/phpunit
```

## License

Released under the [MIT license](LICENSE).
