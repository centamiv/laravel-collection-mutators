<?php

namespace Centamiv\CollectionMutators\Tests;

use Illuminate\Support\Collection;
use Centamiv\CollectionMutators\Tests\TestCase;

class CollectionMutatorsTest extends TestCase
{
    public function test_it_can_update_where()
    {
        $collection = new Collection([
            ['id' => 1, 'name' => 'Taylor', 'active' => false],
            ['id' => 2, 'name' => 'Abigail', 'active' => true],
        ]);

        // 1. Test base
        $updated = $collection->updateWhere(['id' => 1], ['active' => true, 'name' => 'Otwell']);

        $this->assertTrue($updated[0]['active']);
        $this->assertSame('Otwell', $updated[0]['name']);

        // 2. Verifica dell'immutabilità della Collection originale
        $this->assertFalse($collection[0]['active']);
        $this->assertSame('Taylor', $collection[0]['name']);

        // 3. Test con oggetti (StdClass) per verificare il cloning
        $obj1 = (object) ['id' => 1, 'name' => 'Taylor'];
        $obj2 = (object) ['id' => 2, 'name' => 'Abigail'];
        $objectCollection = new Collection([$obj1, $obj2]);

        $updatedObjects = $objectCollection->updateWhere(['id' => 1], ['name' => 'Otwell']);

        $this->assertSame('Otwell', $updatedObjects[0]->name);
        // L'oggetto originale non deve essere stato modificato
        $this->assertSame('Taylor', $obj1->name);
    }
}
