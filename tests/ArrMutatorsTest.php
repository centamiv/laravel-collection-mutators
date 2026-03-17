<?php

namespace Centamiv\CollectionMutators\Tests;

use Centamiv\CollectionMutators\Tests\TestCase;
use Illuminate\Support\Arr;

class ArrMutatorsTest extends TestCase
{
    public function test_it_can_update_where()
    {
        $array = [
            ['id' => 1, 'name' => 'Taylor', 'role' => 'developer'],
            ['id' => 2, 'name' => 'Abigail', 'role' => 'developer'],
        ];

        // 1. Test base con singola condizione
        $result = Arr::updateWhere($array, ['id' => 1], ['name' => 'Otwell']);

        $this->assertSame('Otwell', $result[0]['name']);
        $this->assertSame('developer', $result[0]['role']); // La chiave non aggiornata deve rimanere intatta
        $this->assertSame('Abigail', $result[1]['name']); // Il secondo elemento non deve cambiare

        // 2. Test con condizioni multiple nel $where
        $result = Arr::updateWhere($array, ['role' => 'developer', 'name' => 'Abigail'], ['role' => 'manager']);

        $this->assertSame('developer', $result[0]['role']); // Taylor rimane developer
        $this->assertSame('manager', $result[1]['role']); // Abigail diventa manager

        // 3. Test con Dot Notation (Array annidati)
        $nestedArray = [
            ['id' => 1, 'settings' => ['theme' => 'light', 'notifications' => true]],
            ['id' => 2, 'settings' => ['theme' => 'dark', 'notifications' => false]],
        ];

        $result = Arr::updateWhere($nestedArray, ['id' => 1], ['settings.theme' => 'dark']);

        $this->assertSame('dark', $result[0]['settings']['theme']);
        $this->assertTrue($result[0]['settings']['notifications']); // Resto intatto
        $this->assertSame('light', $nestedArray[0]['settings']['theme']);
    }
}
