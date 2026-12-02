document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('tableSearchInput');
    const table = document.getElementById('studentsTable');

    if (!searchInput || !table) {
        return;
    }

    const tbody = table.querySelector('tbody');
    const rows = Array.from(tbody.querySelectorAll('tr.student-row'));

    let noMatchRow = document.getElementById('noClientMatchRow');
    if (!noMatchRow && rows.length > 0) {
        noMatchRow = document.createElement('tr');
        noMatchRow.id = 'noClientMatchRow';
        noMatchRow.style.display = 'none';
        noMatchRow.innerHTML = '<td colspan="11" class="empty-cell">No matching records found.</td>';
        tbody.appendChild(noMatchRow);
    }

    function filterRows() {
        const query = searchInput.value.trim().toLowerCase();
        let visibleCount = 0;

        rows.forEach(function (row) {
            const text = row.textContent.toLowerCase();
            const matches = query === '' || text.includes(query);
            row.style.display = matches ? '' : 'none';
            if (matches) {
                visibleCount++;
            }
        });

        if (noMatchRow) {
            noMatchRow.style.display = visibleCount === 0 ? '' : 'none';
        }
    }

    searchInput.addEventListener('input', filterRows);
});
