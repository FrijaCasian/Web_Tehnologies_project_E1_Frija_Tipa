document.addEventListener('DOMContentLoaded', function () {
    const usersTable = document.getElementById('admin-users-table');
    const messageBox = document.getElementById('admin-message');
    const addUserForm = document.getElementById('admin-add-user-form');

    function showMessage(text, type = 'success') {
        if (!messageBox) return;
        messageBox.textContent = text;
        messageBox.className = `alert ${type === 'error' ? 'error' : 'success'}`;
        setTimeout(() => {
            messageBox.textContent = '';
            messageBox.className = '';
        }, 6000);
    }

    function fetchUsers() {
        fetch(window.APP_URL + '/api/users.php', {
            credentials: 'same-origin'
        })
        .then(response => response.json())
        .then(data => {
            if (!data.success) {
                showMessage(data.message || 'Unable to load users', 'error');
                return;
            }

            const users = data.data;
            if (!users || users.length === 0) {
                usersTable.querySelector('tbody').innerHTML = '<tr><td colspan="5">No users found.</td></tr>';
                return;
            }

            usersTable.querySelector('tbody').innerHTML = users.map(user => {
                const manageRole = user.role === 'admin' ? 'family' : 'admin';
                return `
                    <tr>
                        <td>${user.id}</td>
                        <td>${user.username}</td>
                        <td>${user.email}</td>
                        <td>${user.role}</td>
                        <td>
                            <button class="button-link" data-action="toggle-role" data-id="${user.id}" data-role="${manageRole}">${user.role === 'admin' ? 'Demote' : 'Promote'}</button>
                            <button class="button-link" data-action="delete-user" data-id="${user.id}">Delete</button>
                        </td>
                    </tr>
                `;
            }).join('');
        })
        .catch(() => {
            showMessage('Unable to load user list.', 'error');
        });
    }

    function updateUser(userId, payload) {
        return fetch(window.APP_URL + `/api/users.php?id=${userId}`, {
            method: 'PUT',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(payload)
        })
        .then(response => response.json());
    }

    usersTable.addEventListener('click', function (event) {
        const button = event.target.closest('button[data-action]');
        if (!button) return;

        const action = button.dataset.action;
        const userId = button.dataset.id;

        if (action === 'toggle-role') {
            const role = button.dataset.role;
            updateUser(userId, { role })
                .then(data => {
                    if (data.success) {
                        showMessage(data.message);
                        fetchUsers();
                    } else {
                        showMessage(data.message || 'Failed to update user role', 'error');
                    }
                });
        }

        if (action === 'delete-user') {
            if (!confirm('Delete this user? This action cannot be undone.')) {
                return;
            }
            fetch(window.APP_URL + `/api/users.php?id=${userId}`, {
                method: 'DELETE',
                credentials: 'same-origin'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showMessage(data.message);
                    fetchUsers();
                } else {
                    showMessage(data.message || 'Failed to delete user', 'error');
                }
            });
        }
    });

    if (addUserForm) {
        addUserForm.addEventListener('submit', function (event) {
            event.preventDefault();
            const formData = new FormData(addUserForm);
            const payload = {
                username: formData.get('username').trim(),
                email: formData.get('email').trim(),
                password: formData.get('password').trim(),
                role: formData.get('role')
            };

            fetch(window.APP_URL + '/api/users', {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(payload)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showMessage('User created successfully');
                    addUserForm.reset();
                    fetchUsers();
                } else {
                    showMessage(data.message || 'Failed to create user', 'error');
                }
            });
        });
    }

    fetchUsers();
});
