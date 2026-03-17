<?php

namespace Centamiv\CollectionMutators\Tests;

use Centamiv\CollectionMutators\Tests\TestCase;
use Illuminate\Support\LazyCollection;

class LazyCollectionMutatorsTest extends TestCase
{
    public function test_it_can_update_where()
    {
        $lazyCollection = LazyCollection::make(function () {
            yield ['id' => 1, 'name' => 'Taylor', 'active' => false];
            yield ['id' => 2, 'name' => 'Abigail', 'active' => true];
        });

        $updated = $lazyCollection->updateWhere(['id' => 1], ['active' => true, 'name' => 'Otwell']);

        // Verifichiamo che restituisca ancora una LazyCollection e non valuti subito i dati
        $this->assertInstanceOf(LazyCollection::class, $updated);

        // Ora "tiriamo" i dati per verificare i valori
        $results = $updated->all();

        $this->assertTrue($results[0]['active']);
        $this->assertSame('Otwell', $results[0]['name']);
        
        $this->assertSame('Abigail', $results[1]['name']);
    }
    
}