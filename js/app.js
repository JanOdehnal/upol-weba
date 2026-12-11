export function fill_info_container(id, type, message) {
    const infoContainer = document.getElementById(id);
    if (!infoContainer) {
        return;
    }

    const alert = document.createElement('div');
    alert.className = `alert alert-${type} alert-dismissible fade show`;
    alert.setAttribute('role', 'alert');
    alert.textContent = message;
    infoContainer.appendChild(alert);

    
    delete_alert(alert);
    infoContainer.style.visibility = 'visible';
}

function delete_alert(alert) {
    const timeout = setTimeout(() => {
        alert.remove();
    }, 5000);
}