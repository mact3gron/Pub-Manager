<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Package;
use App\services\PackageService;
use App\traits\ResponseHandler;

class PackageController extends Controller {

    use ResponseHandler;

    public function __construct(
        protected PackageService $packageService
    ) {}

    // Összes kiszerelés lekérdezése
    public function getPackages() {

        $packages = $this->packageService->getPackages();

        return $this->sendResponse($packages);
    }

    // Egy kiszerelés lekérdezése
    public function getPackage(Package $package) {

        return $this->sendResponse($package);
    }

    // Új kiszerelés felvétele
    public function createPackage(Request $request) {

        $validated = $request->validate([
            "package" => "required|string|max:20"
        ]);

        $package = $this->packageService->create($validated);

        return $this->sendResponse(
            $package, "Sikeres kiszerelésfelvétel", 201
        );
    }

    // Kiszerelés módosítása
    public function updatePackage(Package $package, Request $request) {

        $validated = $request->validate([
            "package" => "required|string|max:20"
        ]);

        $package = $this->packageService->update($package, $validated);

        return $this->sendResponse(
            $package, "Kiszerelés sikeresen módosítva"
        );
    }

    // Kiszerelés törlése
    public function deletePackage(Package $package) {

        $success = $this->packageService->destroy($package);

        return $this->sendResponse(
            $success, "Kiszerelés sikeresen törölve"
        );
    }
}
