document.addEventListener('DOMContentLoaded', () => {
    const rows = document.getElementById('penaltyRows');
    const addButton = document.getElementById('addPenalty');
    const form = document.getElementById('registerHForm');

    if (!rows || !addButton || !form) return;

    const formatDate = (date) => new Intl.DateTimeFormat('id-ID', {
        day: '2-digit', month: '2-digit', year: 'numeric',
    }).format(date);

    function updateRow(row) {
        const days = Number.parseInt(row.querySelector('.penalty-days')?.value, 10);
        const startValue = row.querySelector('.penalty-start')?.value;
        const output = row.querySelector('.penalty-end');
        if (!output) return;

        if (!days || days < 1 || !startValue) {
            output.textContent = '';
            return;
        }

        const [year, month, day] = startValue.split('-').map(Number);
        const end = new Date(year, month - 1, day);
        end.setDate(end.getDate() + days - 1);
        output.textContent = `Perkiraan tanggal selesai: ${formatDate(end)}`;
    }

    function updateTitles() {
        const allRows = [...rows.querySelectorAll('.penalty-row')];
        allRows.forEach((row, index) => {
            const title = row.querySelector('.penalty-title');
            const remove = row.querySelector('.remove-penalty');
            if (title) title.textContent = `Hukuman ${index + 1}`;
            if (remove) remove.classList.toggle('invisible', allRows.length === 1);
            updateRow(row);
        });
    }

    addButton.addEventListener('click', () => {
        const first = rows.querySelector('.penalty-row');
        if (!first) return;

        const clone = first.cloneNode(true);
        clone.querySelectorAll('input').forEach((input) => { input.value = ''; });
        clone.querySelectorAll('select').forEach((select) => { select.selectedIndex = 0; });
        const remove = clone.querySelector('.remove-penalty');
        remove?.classList.remove('invisible');
        rows.appendChild(clone);
        updateTitles();
    });

    rows.addEventListener('input', (event) => {
        const row = event.target.closest('.penalty-row');
        if (row) updateRow(row);
    });
    rows.addEventListener('change', (event) => {
        const row = event.target.closest('.penalty-row');
        if (row) updateRow(row);
    });
    rows.addEventListener('click', (event) => {
        const remove = event.target.closest('.remove-penalty');
        if (!remove || rows.querySelectorAll('.penalty-row').length <= 1) return;
        remove.closest('.penalty-row').remove();
        updateTitles();
    });

    updateTitles();
});
