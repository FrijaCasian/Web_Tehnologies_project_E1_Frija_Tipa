/**
 * Funcții Universale pentru Opțiunile de pe Site (Modifică / Șterge)
 */

// 1. Deschide fereastra de modificare și completează câmpurile cu datele vechi
function deschideEditare(id, jsonString) {
    const dateCurente = JSON.parse(decodeURIComponent(jsonString));
    
    document.getElementById('edit-resource-id').value = id;
    
    // Identificăm automat ce fel de câmpuri avem în rândul selectat
    document.getElementById('edit-field-name').value = dateCurente.name || dateCurente.title || '';
    document.getElementById('edit-field-date').value = dateCurente.birth_date || dateCurente.scheduled_date || dateCurente.event_date || '';
    
    // Afișăm fereastra pe ecran
    document.getElementById('modal-editare').style.display = 'flex';
}

function inchideEditare() {
    document.getElementById('modal-editare').style.display = 'none';
}

// 2. Trimite modificările pe server când apeși „Salvează” pe site
async function salveazaModificarea() {
    const endpoint = document.getElementById('edit-resource-type').value; // ex: children
    const id = document.getElementById('edit-resource-id').value;
    
    const nume = document.getElementById('edit-field-name').value;
    const data = document.getElementById('edit-field-date').value;
    
    // Construim pachetul de date în funcție de endpoint
    let pachetDate = {};
    if (endpoint === 'children') {
        pachetDate = { name: nume, birth_date: data };
    } else {
        pachetDate = { title: nume, scheduled_date: data, event_date: data };
    }
    
    try {
        // Trimitem cererea PUT către fișierul tău PHP prin index.php
        const response = await fetch(`/api/${endpoint}.php?id=${id}`, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(pachetDate)
        });
        
        const rezultat = await response.json();
        
        if (rezultat.success) {
            alert("Modificarea a fost salvată pe site!");
            window.location.reload(); // Refresh la pagină ca să vezi datele noi
        } else {
            alert("Eroare la salvare: " + rezultat.message);
        }
    } catch (err) {
        alert("A apărut o eroare de rețea.");
    }
}

// 3. Execută ștergerea direct de pe site când apeși „Șterge”
async function stergeResursa(endpoint, id) {
    if (!confirm("Sigur vrei să ștergi această înregistrare de pe site?")) {
        return;
    }
    
    try {
        // Trimitem cererea DELETE către fișierul tău PHP prin index.php
        const response = await fetch(`/api/${endpoint}.php?id=${id}`, {
            method: 'DELETE'
        });
        
        const rezultat = await response.json();
        
        if (rezultat.success) {
            alert("Ștergerea a fost efectuată cu succes!");
            // Eliminăm rândul din tabel instantaneu de pe ecran, fără refresh!
            const elementSterg = document.getElementById(`item-row-${id}`);
            if (elementSterg) elementSterg.remove();
        } else {
            alert("Eroare la ștergere: " + rezultat.message);
        }
    } catch (err) {
        alert("Nu s-a putut efectua ștergerea.");
    }
}