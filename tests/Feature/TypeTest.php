<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Database\Eloquent\Collection;
use App\Models\Type;
use App\services\TypeService;

class TypeTest extends TestCase {

    use RefreshDatabase;

    // Összes típus lekérdezése
    public function test_get_types() {

        Type::factory()->count(3)->create();

        $response = $this->getJson("/api/types");

        $response->assertOk();

        $response->assertJsonCount(3, "data");

        $response->assertJsonStructure([
            "data" => [
                "*" => [
                    "id",
                    "type"
                ]
            ]
        ]);

        $this->assertInstanceOf(
            Collection::class,
            app(TypeService::class)->getTypes()
        );
    }

    // Új típus sikeres felvétele
    public function test_create_type() {

        $response = $this->postJson("/api/types", [
            "type" => "Gyümölcssör"
        ]);

        $response->assertCreated();

        $this->assertDatabaseHas("types", [
            "type" => "Gyümölcssör"
        ]);
    }

    // Típus sikeres módosítása
    public function test_update_type() {

        $type = Type::factory()->create();

        $response = $this->putJson("/api/types/{$type->id}", [
            "type" => "Módosított típus"
        ]);

        $response->assertOk();

        $this->assertDatabaseHas("types", [
            "id" => $type->id,
            "type" => "Módosított típus"
        ]);
    }

    // Típus sikeres törlése
    public function test_delete_type() {

        $type = Type::factory()->create();

        $count = Type::count();

        $response = $this->deleteJson("/api/types/{$type->id}");

        $response->assertOk();

        $this->assertDatabaseMissing("types", [
            "id" => $type->id
        ]);

        $this->assertDatabaseCount("types", $count - 1);
    }
}
