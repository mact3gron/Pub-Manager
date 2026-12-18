<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Type;
use App\services\TypeService;
use App\traits\ResponseHandler;

class TypeController extends Controller {

    use ResponseHandler;

    public function __construct(
        protected TypeService $typeService
    ) {}

    // Összes típus lekérdezése
    public function getTypes() {

        $types = $this->typeService->getTypes();

        return $this->sendResponse($types);
    }

    // Egy típus lekérdezése
    public function getType(Type $type) {

        return $this->sendResponse($type);
    }

    // Új típus felvétele
    public function createType(Request $request) {

        $validated = $request->validate([
            "type" => "required|string|max:20"
        ]);

        $type = $this->typeService->create($validated);

        return $this->sendResponse(
            $type, "Sikeres típusfelvétel", 201
        );
    }

    // Típus módosítása
    public function updateType(Type $type, Request $request) {

        $validated = $request->validate([
            "type" => "required|string|max:20"
        ]);

        $type = $this->typeService->update($type, $validated);

        return $this->sendResponse(
            $type, "Típus sikeresen módosítva"
        );
    }

    // Típus törlése
    public function deleteType(Type $type) {

        $success = $this->typeService->destroy($type);

        return $this->sendResponse(
            $success, "Típus sikeresen törölve"
        );
    }
}
