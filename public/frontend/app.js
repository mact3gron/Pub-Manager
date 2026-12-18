// API alapértelmezett útvonala
const API_URL = "/api";

// Aktuálisan kiválasztott kategória
let currentTable = "drinks";

// Adatok tárolása
let database = {
    drinks: [],
    types: [],
    packages: []
};

let deleteId = null;
let loading = false;

// Bootstrap felugró ablakok
const recordModal = new bootstrap.Modal(
    document.getElementById("recordModal")
);

const deleteModal = new bootstrap.Modal(
    document.getElementById("deleteModal")
);

// Kategóriák megnevezése
const titles = {
    drinks: "Italok",
    types: "Típusok",
    packages: "Kiszerelések"
};

// API kommunikáció
async function apiRequest(endpoint, method = "GET", data = null) {

    const options = {
        method: method,
        headers: {
            "Accept": "application/json",
            "Content-Type": "application/json"
        }
    };

    if (data !== null) {
        options.body = JSON.stringify(data);
    }

    const response = await fetch(API_URL + endpoint, options);

    const result = await response.json();

    if (!response.ok || result.success === false) {

        const errorMessage = result.errors
            ? Object.values(result.errors).flat().join(" ")
            : result.message;

        throw new Error(errorMessage || "Sikertelen művelet!");
    }

    return result;
}

// Összes adat betöltése
async function refreshData() {

    const [drinks, types, packages] = await Promise.all([
        apiRequest("/drinks"),
        apiRequest("/types"),
        apiRequest("/packages")
    ]);

    database.drinks = drinks.data;
    database.types = types.data;
    database.packages = packages.data;

    updateStatistics();
    searchData();
}

// Statisztikai kártyák frissítése
function updateStatistics() {

    document.getElementById("drinkCount").textContent =
        database.drinks.length;

    document.getElementById("typeCount").textContent =
        database.types.length;

    document.getElementById("packageCount").textContent =
        database.packages.length;
}

// Kategóriák közötti navigáció
function loadData(table) {

    currentTable = table;

    document.getElementById("tableTitle").textContent =
        titles[table];

    document.getElementById("searchInput").value = "";

    // Italoknál csak listázás
    document.getElementById("addButton").hidden =
        table === "drinks";

    // Aktív menüpont beállítása
    const buttons = document.querySelectorAll(".nav-btn");

    const tables = ["drinks", "types", "packages"];

    buttons.forEach((button, index) => {
        button.classList.toggle("active", tables[index] === table);
    });

    renderTable(database[table]);
}

// Táblázat megjelenítése
function renderTable(records) {

    const tableHead = document.getElementById("tableHead");
    const tableBody = document.getElementById("tableBody");

    tableHead.replaceChildren();
    tableBody.replaceChildren();

    let columns = [];

    if (currentTable === "drinks") {

        columns = [
            "ID",
            "Ital neve",
            "Mennyiség",
            "Ár",
            "Típus",
            "Kiszerelés"
        ];

    } else {

        columns = [
            "ID",
            "Megnevezés",
            "Műveletek"
        ];
    }

    // Táblázat fejlécének létrehozása
    const headerRow = document.createElement("tr");

    columns.forEach(column => {

        const th = document.createElement("th");
        th.textContent = column;

        headerRow.appendChild(th);
    });

    tableHead.appendChild(headerRow);

    // Üres találati lista
    if (records.length === 0) {

        const row = tableBody.insertRow();
        const cell = row.insertCell();

        cell.colSpan = columns.length;
        cell.className = "text-center py-4";
        cell.textContent = "Nincs megjeleníthető adat.";
    }

    // Rekordok megjelenítése
    records.forEach(record => {

        const row = tableBody.insertRow();

        if (currentTable === "drinks") {

            row.insertCell().textContent = record.id;
            row.insertCell().textContent = record.name;
            row.insertCell().textContent = record.amount;

            row.insertCell().textContent =
                Number(record.price).toLocaleString("hu-HU") + " Ft";

            row.insertCell().textContent = record.type;
            row.insertCell().textContent = record.package;

        } else {

            const field = currentTable === "types"
                ? "type"
                : "package";

            row.insertCell().textContent = record.id;
            row.insertCell().textContent = record[field];

            const actions = row.insertCell();

            // Módosítás gomb
            const editButton = document.createElement("button");

            editButton.className = "btn btn-edit";
            editButton.innerHTML =
                '<i class="bi bi-pencil-square"></i> Módosítás';

            editButton.onclick = () => openEditModal(record);

            // Törlés gomb
            const deleteButton = document.createElement("button");

            deleteButton.className = "btn btn-delete";
            deleteButton.innerHTML =
                '<i class="bi bi-trash"></i> Törlés';

            deleteButton.onclick = () => openDeleteModal(record);

            actions.appendChild(editButton);
            actions.appendChild(deleteButton);
        }
    });

    // Találatok száma
    document.getElementById("recordCount").textContent =
        records.length;
}

// Keresés
function searchData() {

    const searchText = document
        .getElementById("searchInput")
        .value
        .trim()
        .toLowerCase();

    const filteredData = database[currentTable].filter(record => {

        return Object.values(record).some(value => {

            return String(value)
                .toLowerCase()
                .includes(searchText);
        });
    });

    renderTable(filteredData);
}

// Új rekord felvételi ablak
function openCreateModal() {

    if (loading || currentTable === "drinks") return;

    document.getElementById("recordForm").reset();

    document.getElementById("recordId").value = "";

    document.getElementById("modalTitle").textContent =
        currentTable === "types"
            ? "Új típus felvétele"
            : "Új kiszerelés felvétele";

    recordModal.show();
}

// Módosítási ablak
function openEditModal(record) {

    if (loading) return;

    const field = currentTable === "types"
        ? "type"
        : "package";

    document.getElementById("recordId").value = record.id;

    document.getElementById("recordName").value = record[field];

    document.getElementById("modalTitle").textContent =
        currentTable === "types"
            ? "Típus módosítása"
            : "Kiszerelés módosítása";

    recordModal.show();
}

// Új rekord mentése vagy meglévő módosítása
document.getElementById("recordForm")
    .addEventListener("submit", async function(event) {

        event.preventDefault();

        if (loading || currentTable === "drinks") return;

        const id = document.getElementById("recordId").value;

        const name = document
            .getElementById("recordName")
            .value
            .trim();

        if (!name) {
            alert("A megnevezés nem lehet üres!");
            return;
        }

        const field = currentTable === "types"
            ? "type"
            : "package";

        const data = {
            [field]: name
        };

        const endpoint = id
            ? `/${currentTable}/${id}`
            : `/${currentTable}`;

        const method = id ? "PUT" : "POST";

        loading = true;

        try {

            const result = await apiRequest(
                endpoint,
                method,
                data
            );

            recordModal.hide();

            showMessage(result.message, "success");

            try {
                await refreshData();
            } catch (error) {
                showMessage(
                    "A mentés sikerült, de az adatok frissítése nem. " +
                    "Frissítsd az oldalt!",
                    "danger"
                );
            }

        } catch (error) {

            alert(error.message);

        } finally {

            loading = false;
        }
    });

// Törlés megerősítő ablak
function openDeleteModal(record) {

    if (loading) return;

    const field = currentTable === "types"
        ? "type"
        : "package";

    // Használatban lévő rekord védelme
    const inUse = database.drinks.some(drink =>
        drink[field] === record[field]
    );

    if (inUse) {

        showMessage(
            "Ez a rekord használatban van egy italnál, ezért nem törölhető.",
            "danger"
        );

        return;
    }

    deleteId = record.id;

    document.getElementById("deleteName").textContent =
        record[field];

    deleteModal.show();
}

// Rekord törlése
async function deleteRecord() {

    if (loading || deleteId === null) return;

    loading = true;

    try {

        const result = await apiRequest(
            `/${currentTable}/${deleteId}`,
            "DELETE"
        );

        deleteModal.hide();

        deleteId = null;

        showMessage(result.message, "success");

        try {
            await refreshData();
        } catch (error) {
            showMessage(
                "A törlés sikerült, de frissíteni kell az oldalt!",
                "danger"
            );
        }

    } catch (error) {

        deleteModal.hide();
        showMessage(error.message, "danger");

    } finally {

        loading = false;
    }
}

// Értesítések megjelenítése
let messageTimer;

function showMessage(message, type) {

    const container = document.getElementById("message");

    container.replaceChildren();

    const alertBox = document.createElement("div");

    alertBox.className = `alert alert-${type}`;
    alertBox.textContent = message;
    alertBox.setAttribute("role", "alert");

    container.appendChild(alertBox);

    clearTimeout(messageTimer);

    messageTimer = setTimeout(() => {
        container.replaceChildren();
    }, 4000);
}

// Oldal indulásakor adatok betöltése
document.addEventListener("DOMContentLoaded", async function() {

    loading = true;

    loadData("drinks");

    try {

        await refreshData();

    } catch (error) {

        console.error(error);

        showMessage(
            "Nem sikerült betölteni az adatokat! " + error.message,
            "danger"
        );

    } finally {

        loading = false;
    }
});
