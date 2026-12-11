import { fill_info_container } from '../app.js';


document.querySelectorAll('.delete-user-link').forEach((link) => {
    link.addEventListener('click', async (event) => {
        const confirmed = confirm('Are you sure you want to delete this user? This action cannot be undone.');
        if (!confirmed) {
            return;
        }
        event.preventDefault();

        try {
            const response = await fetch(link.href, {
                headers: { Accept: 'application/json' }
            });
            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || 'Failed to delete user.');
            }

            fill_info_container('info-container', 'success', 'User deleted successfully.');
            link.closest('tr')?.remove();
        } catch (error) {
            fill_info_container('info-container', 'danger', error.message);
        }
    });
});

function showDeleteMessage(type, message) {
    const infoContainer = document.getElementById('info-container');
    if (!infoContainer) {
        return;
    }

    const alert = document.createElement('div');
    alert.className = `alert alert-${type} alert-dismissible fade show`;
    alert.setAttribute('role', 'alert');
    alert.textContent = message;
    infoContainer.replaceChildren(alert);
    infoContainer.style.visibility = 'visible';
}