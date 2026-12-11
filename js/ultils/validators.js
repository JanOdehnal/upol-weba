
import * as app from '../app.js';

const userForm = document.getElementById('user-form');

if (userForm && userForm.action == '/users/create') {
    userForm.addEventListener('submit', async function (event) {
        event.preventDefault();
        const name = document.getElementById('jmeno').value;
        const surname = document.getElementById('surname').value;
        const email = document.getElementById('email').value;
        const role = document.getElementById('role').value;
        const phoneNumber = document.getElementById('phone_number').value;
        const class_ = document.getElementById('class').value;
        const description = document.getElementById('description').value;

        if (!name || !surname || !email || !role || !phoneNumber) {
            app.fill_info_container('info-container', 'danger', 'Please fill in all required fields.');
            return;
        }


        try {
            const response = await fetch(userForm.action, {
                method: userForm.method,
                headers: { Accept: 'application/json' },
                body: new FormData(userForm)
            });
            const contentType = response.headers.get('content-type') || '';
            if (!contentType.includes('application/json')) {
                window.location.replace('/users');
                //app.fill_info_container('info-container', 'danger', 'Unexpected response from server. Please try again.');
            }

            const result = await response.json();
            if (!response.ok || !result.success) {
                throw new Error(result.message || 'Failed to save user.');
            }

            app.fill_info_container('info-container', 'success', 'User saved successfully.');
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${result.user_id}</td>
                <td>${name}</td>
                <td>${surname}</td>
                <td>${email}</td>
                <td>${role}</td>
                <td>${phoneNumber}</td>
                <td>${class_}</td>
                <td>${description}</td>
                <td>` + (window.SESSION.user_role === "teacher" ? `
                    <a href="/users/edit?id=${result.user_id}">Edit</a> | 
                    <a href="/users/delete?id=${result.user_id}">Delete</a>
                    ` : '') + `</td>`;
            document.getElementById('user-table').getElementsByTagName('tbody')[0].appendChild(tr); 

        } catch (error) {
            app.fill_info_container('info-container', 'danger', error.message);
        }
    });
}
