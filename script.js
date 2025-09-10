document.addEventListener("DOMContentLoaded", () => loadNotes("all"));

function loadNotes(filter) {
    fetch("notes.php?filter=" + filter)
        .then(response => response.json())
        .then(data => {
            document.querySelector(".notes-grid").innerHTML = "";
            document.getElementById("note-title").textContent = filter === "favorites" ? "Favorites" : filter === "archives" ? "Archived Notes" : "All Notes";
            data.forEach(note => {
                document.querySelector(".notes-grid").innerHTML += `
                    <div class="note-card ${note.is_favorite ? 'favorite' : ''} ${note.is_archived ? 'archived' : ''}" id="note-${note.id}">
                        <h3>${note.title}</h3>
                        <p>${note.content}</p>
                        <div class="note-actions">
                            <button onclick="toggleFavorite(${note.id})">${note.is_favorite ? '❤️' : '🤍'}</button>
                            <button onclick="toggleArchive(${note.id})">📂</button>
                            <button onclick="deleteNote(${note.id})">🗑️</button>
                        </div>
                    </div>
                `;
            });
        });
}

function addNote() {
    let title = prompt("Enter Note Title:");
    let content = prompt("Enter Note Content:");
    if (title && content) {
        fetch("notes.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: `action=create&title=${title}&content=${content}`
        }).then(() => loadNotes("all"));
    }
}

function deleteNote(id) {
    if (confirm("Delete this note?")) {
        fetch("notes.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: `action=delete&id=${id}`
        }).then(() => loadNotes("all"));
    }
}

function toggleFavorite(id) {
    fetch("notes.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `action=favorite&id=${id}`
    }).then(() => loadNotes("all"));
}

function toggleArchive(id) {
    fetch("notes.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `action=archive&id=${id}`
    }).then(() => loadNotes("all"));
}