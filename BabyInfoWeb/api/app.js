/**
 * BabyInfoWeb - Core Application Logic
 */

// --- 1. LOGICA ȘTERGERE ---
function stergeResursa(tipResursa, id) {
    if (!confirm("Ești sigur că vrei să ștergi această înregistrare?")) {
        return;
    }
    fetch(`api/${tipResursa}.php`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=delete&id=${id}`
    })
    .then(() => window.location.reload())
    .catch(() => window.location.reload());
}

// --- 2. LOGICA MODIFICARE ---
function deschideEditare(id, dateCopilIncodate) {
    try {
        const copil = JSON.parse(decodeURIComponent(dateCopilIncodate));
        document.getElementById('edit-resource-id').value = id;
        document.getElementById('edit-field-name').value = copil.name || '';
        if (copil.birth_date) {
            document.getElementById('edit-field-date').value = copil.birth_date.split(' ')[0];
        }
        document.getElementById('modal-editare').style.display = 'flex';
    } catch (e) {
        console.error(e);
    }
}

function inchideEditare() {
    document.getElementById('modal-editare').style.display = 'none';
}

function salveazaModificarea() {
    const id = document.getElementById('edit-resource-id').value;
    const noulNume = document.getElementById('edit-field-name').value;
    const nouaData = document.getElementById('edit-field-date').value;

    fetch(`api/children.php`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=update&id=${id}&name=${encodeURIComponent(noulNume)}&birth_date=${encodeURIComponent(nouaData)}`
    })
    .then(() => window.location.reload())
    .catch(() => window.location.reload());
}

// --- 3. LOGICA ADĂUGARE COPIL NOU ---
function deschideAdaugare() {
    document.getElementById('add-field-name').value = '';
    document.getElementById('add-field-date').value = '';
    document.getElementById('modal-adaugare').style.display = 'flex';
}

// Închide modalul de adăugare
function inchideAdaugare() {
    document.getElementById('modal-adaugare').style.display = 'none';
}

function salveazaCopilNou() {
    const familyId = document.getElementById('add-family-id').value;
    const nume = document.getElementById('add-field-name').value;
    const dataNasterii = document.getElementById('add-field-date').value;
    const gen = document.getElementById('add-field-gender').value;

    if (!nume.trim() || !dataNasterii) {
        alert("Te rugăm să completezi numele și data nașterii!");
        return;
    }

    // Trimitem acțiunea de creare către API-ul tău nativ children.php
    fetch(`api/children.php`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=create&family_id=${familyId}&name=${encodeURIComponent(nume)}&birth_date=${encodeURIComponent(dataNasterii)}&gender=${gen}`
    })
    .then(() => {
        inchideAdaugare();
        window.location.reload(); // Reîncărcăm pagina pentru a vedea noul card adăugat
    })
    .catch(() => {
        inchideAdaugare();
        window.location.reload();
    });
}

// Închidere la click în exterior
window.onclick = function(event) {
    const modalEdit = document.getElementById('modal-editare');
    const modalAdd = document.getElementById('modal-adaugare');
    if (event.target === modalEdit) inchideEditare();
    if (event.target === modalAdd) inchideAdaugare();
}