<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Database\Eloquent\Collection;
use App\Models\Package;
use App\services\PackageService;

class PackageTest extends TestCase {

    use RefreshDatabase;

    // Összes kiszerelés lekérdezése
    public function test_get_packages() {

        Package::factory()->count(3)->create();

        $response = $this->getJson("/api/packages");

        $response->assertOk();

        $response->assertJsonCount(3, "data");

        $response->assertJsonStructure([
            "data" => [
                "*" => [
                    "id",
                    "package"
                ]
            ]
        ]);

        $this->assertInstanceOf(
            Collection::class,
            app(PackageService::class)->getPackages()
        );
    }

    // Új kiszerelés sikeres felvétele
    public function test_create_package() {

        $response = $this->postJson("/api/packages", [
            "package" => "1.5l doboz"
        ]);

        $response->assertCreated();

        $this->assertDatabaseHas("packages", [
            "package" => "1.5l doboz"
        ]);
    }

    // Kiszerelés sikeres módosítása
    public function test_update_package() {

        $package = Package::factory()->create();

        $response = $this->putJson("/api/packages/{$package->id}", [
            "package" => "2l palack"
        ]);

        $response->assertOk();

        $this->assertDatabaseHas("packages", [
            "id" => $package->id,
            "package" => "2l palack"
        ]);
    }

    // Kiszerelés sikeres törlése
    public function test_delete_package() {

        $package = Package::factory()->create();

        $count = Package::count();

        $response = $this->deleteJson(
            "/api/packages/{$package->id}"
        );

        $response->assertOk();

        $this->assertDatabaseMissing("packages", [
            "id" => $package->id
        ]);

        $this->assertDatabaseCount("packages", $count - 1);
    }
}
