// --- NAVIGATION ---
function showSection(id){
    document.querySelectorAll('.section').forEach(s=>s.classList.remove('active'));
    document.getElementById(id).classList.add('active');
}
function logout(){ window.location.href='ADMIN.php'; }

// --- MODAL ---
function openModal(id){ document.getElementById(id).style.display='block'; }
function closeModal(id){ document.getElementById(id).style.display='none'; }

// --- EDIT USER ---
function openEditUser(user){
    let modal = document.createElement('div');
    modal.className='modal';
    modal.style.display='block';
    modal.innerHTML = `
    <div class="modal-content">
        <span class="close" onclick="this.parentElement.parentElement.remove()">&times;</span>
        <h2>Modifier Utilisateur</h2>
        <form method="POST">
            <input type="hidden" name="user_action" value="edit">
            <input type="hidden" name="id" value="${user.id}">
            <input type="text" name="Nom" value="${user.Nom}" required>
            <input type="date" name="Datedenaissance" value="${user.Datedenaissance}" required>
            <input type="email" name="Email" value="${user.Email}" required>
            <input type="text" name="Numerodetelephone" value="${user.Numerodetelephone}" required>
            <button type="submit">Modifier</button>
        </form>
    </div>`;
    document.body.appendChild(modal);
}

// --- DELETE USER ---
function openDeleteUser(id){
    if(confirm('Supprimer cet utilisateur ?')){
        let form = document.createElement('form');
        form.method='POST';
        form.innerHTML = `<input type="hidden" name="user_action" value="delete"><input type="hidden" name="id" value="${id}">`;
        document.body.appendChild(form);
        form.submit();
    }
}

// --- EDIT QUESTION ---
function openEditQuestion(q){
    let modal = document.createElement('div');
    modal.className='modal';
    modal.style.display='block';
    modal.innerHTML = `
    <div class="modal-content">
        <span class="close" onclick="this.parentElement.parentElement.remove()">&times;</span>
        <h2>Modifier Question</h2>
        <form method="POST">
            <input type="hidden" name="question_action" value="edit">
            <input type="hidden" name="id" value="${q.id}">
            <input type="text" name="theme" value="${q.theme}" required>
            <input type="text" name="questions" value="${q.questions}" required>
            <input type="text" name="reponse_documentation" value="${q.reponse_documentation}" required>
            <input type="text" name="Choix" value="${q.Choix}" required>
            <button type="submit">Modifier</button>
        </form>
    </div>`;
    document.body.appendChild(modal);
}

// --- DELETE QUESTION ---
function openDeleteQuestion(id){
    if(confirm('Supprimer cette question ?')){
        let form = document.createElement('form');
        form.method='POST';
        form.innerHTML = `<input type="hidden" name="question_action" value="delete"><input type="hidden" name="id" value="${id}">`;
        document.body.appendChild(form);
        form.submit();
    }
}
