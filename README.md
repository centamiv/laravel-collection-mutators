# Laravel Collection Mutators

Laravel Collection Mutators is a lightweight package that extends Laravel's **Collections**, **LazyCollections**, and the **Arr** helper with powerful, immutable mutation methods. 

It allows you to perform common data manipulation tasks—like updating, deleting, or upserting items based on specific conditions—using a clean, fluent API. By following an immutable approach, the package ensures that your original data remains untouched, returning a fresh instance with the modifications applied.

## Functions

The following methods are added to `Collection`, `LazyCollection`, and `Arr`:

- **`updateWhere(array $where, array $update)`**: Updates items that match the given conditions.
- **`deleteWhere(array $where)`**: Removes items that match the given conditions.
- **`upsertWhere(array $where, array $values)`**: Updates matching items or appends a new item if no match is found.
- **`toggleWhere(array $where, string $booleanField)`**: Inverts a boolean field for all matching items.
- **`insertAfterKey($targetKey, $value, $newKey = null)`**: Inserts an element after a specific key.
- **`insertBeforeKey($targetKey, $value, $newKey = null)`**: Inserts an element before a specific key.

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
$users = collect([
    ['id' => 1, 'name' => 'Taylor', 'active' => false],
    ['id' => 2, 'name' => 'Abigail', 'active' => true],
]);

$updated = $users->updateWhere(
    ['id' => 1],
    ['active' => true, 'name' => 'Otwell']
);
```

### `Collection::deleteWhere()`

Remove all items that match the given conditions.

```php
$users = collect([
    ['id' => 1, 'name' => 'Taylor'],
    ['id' => 2, 'name' => 'Abigail'],
]);

$filtered = $users->deleteWhere(['id' => 1]);
// Contains only Abigail
```

### `Collection::upsertWhere()`

Update matching items if they exist, otherwise insert a new item.

```php
$users = collect([
    ['id' => 1, 'name' => 'Taylor'],
]);

// Updates Taylor to Otwell
$users->upsertWhere(['id' => 1], ['name' => 'Otwell']);

// Inserts Abigail because id 2 doesn't exist
$users->upsertWhere(['id' => 2], ['name' => 'Abigail']);
```

### `Collection::toggleWhere()`

Invert a boolean field for all matching items.

```php
$users = collect([
    ['id' => 1, 'active' => false],
]);

$users->toggleWhere(['id' => 1], 'active');
// active is now true
```

### `Collection::insertAfterKey()` / `insertBeforeKey()`

Insert an element into an associative collection at a specific position.

```php
$data = collect([
    'first' => 1,
    'third' => 3,
]);

$data->insertAfterKey('first', 2, 'second');
// ['first' => 1, 'second' => 2, 'third' => 3]

$data->insertBeforeKey('third', 2.5, 'two-and-half');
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

## Testing

Run the test suite with:

```bash
./vendor/bin/phpunit
```

## License

Released under the [MIT license](LICENSE).
