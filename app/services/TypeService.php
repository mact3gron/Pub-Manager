<?php

namespace App\services;

use App\Models\Type;
use Illuminate\Support\Facades\Log;

class TypeService {

    public function __construct() {}

    // Összes típus lekérdezése
    public function getTypes() {

        return Type::all();
    }

    // Azonosító lekérdezése név alapján
    public function getId(string $name): int {

        $type = Type::where("type", $name)->first();

        return $type->id;
    }

    // Új típus felvétele
    public function create(array $validated) {

        $type = Type::create($validated);

        Log::channel("type_create")
            ->info("Új típus felvétele:", $type->toArray());

        return $type;
    }

    // Típus módosítása
    public function update(Type $type, array $validated) {

        $type->update($validated);

        Log::channel("type_update")
            ->info("Típus módosítása:", $type->toArray());

        return $type;
    }

    // Típus törlése
    public function destroy(Type $type) {

        $data = $type->toArray();

        $success = $type->delete();

        if ($success) {

            Log::channel("type_delete")
                ->info("Típus törlése:", $data);
        }

        return $success;
    }
}
