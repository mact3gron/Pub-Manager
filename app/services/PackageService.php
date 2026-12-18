<?php

namespace App\services;

use App\Models\Package;
use Illuminate\Support\Facades\Log;

class PackageService {

    public function __construct() {}

    // Összes kiszerelés lekérdezése
    public function getPackages() {

        return Package::all();
    }

    // Azonosító lekérdezése név alapján
    public function getId(string $name): int {

        $package = Package::where("package", $name)->first();

        return $package->id;
    }

    // Új kiszerelés felvétele
    public function create(array $validated) {

        $package = Package::create($validated);

        Log::channel("package_create")
            ->info("Új kiszerelés felvétele:", $package->toArray());

        return $package;
    }

    // Kiszerelés módosítása
    public function update(Package $package, array $validated) {

        $package->update($validated);

        Log::channel("package_update")
            ->info("Kiszerelés módosítása:", $package->toArray());

        return $package;
    }

    // Kiszerelés törlése
    public function destroy(Package $package) {

        $data = $package->toArray();

        $success = $package->delete();

        if ($success) {

            Log::channel("package_delete")
                ->info("Kiszerelés törlése:", $data);
        }

        return $success;
    }
}
