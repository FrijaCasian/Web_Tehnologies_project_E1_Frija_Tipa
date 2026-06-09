document.addEventListener('DOMContentLoaded', function () {
    const grid = document.getElementById('children-grid');
    const count = document.getElementById('children-count');
    const message = document.getElementById('children-message');

    if (!grid || !count) {
        return;
    }

    fetch(window.APP_URL + '/api/children.php', {
        credentials: 'same-origin'
    })
    .then(response => response.json())
    .then(data => {
        if (!data.success) {
            if (message) {
                message.textContent = data.message || 'Unable to load children.';
            }
            return;
        }

        const children = data.data || [];
        count.textContent = children.length;

        if (children.length === 0) {
            grid.innerHTML = '<div class="card"><p>No children added yet. <a href="add-child.php">Add a child</a></p></div>';
            return;
        }

        grid.innerHTML = children.map(child => {
            const birthDate = new Date(child.birth_date);
            const ageMonths = Math.floor((Date.now() - birthDate.getTime()) / (1000 * 60 * 60 * 24 * 30));
            const age = ageMonths < 12 ? `${ageMonths} months` : `${Math.floor(ageMonths / 12)} years`;
            return `
                <div class="card">
                    <h3>${child.name}</h3>
                    <p>Born: ${birthDate.toLocaleDateString()}</p>
                    <p>Age: ${age}</p>
                    <a href="child-dashboard.php?id=${child.id}"><button>View Child</button></a>
                </div>
            `;
        }).join('');
    })
    .catch(() => {
        if (message) {
            message.textContent = 'Unable to load data right now.';
        }
    });
});
