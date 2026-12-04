
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('table[data-ajax-table="true"]').forEach(function (table) {
        if (table.dataset.initialized === 'true') return;
        table.dataset.initialized = 'true';

        const url = table.dataset.url, tbody = table.querySelector('tbody'), headers = table.querySelectorAll('thead th');
        const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
        const searchInput = document.querySelector(table.dataset.searchSelector || '');
        const filterConfig = table.dataset.filters ? JSON.parse(table.dataset.filters) : {};
        const selectable = table.dataset.selectable === 'true';
        let page = 1, limit = parseInt(table.dataset.pageSize || 10), search = '', sortColumn = '', sortDirection = 'asc', total = 0, loading = false;

        const wrapper = document.createElement('div');
        wrapper.className = 'd-flex justify-content-between align-items-center flex-wrap gap-2 mt-3';
        table.parentElement.appendChild(wrapper);

        const escapeHTML = value => String(value ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[c]));
        const filters = () => Object.fromEntries(Object.entries(filterConfig).map(([key, selector]) => [key, document.querySelector(selector)?.value || '']));
        const selected = () => Array.from(tbody.querySelectorAll('.table-row-check:checked')).map(input => input.value);

        function renderRows(rows) {
            tbody.innerHTML = '';
            if (!rows.length) {
                tbody.innerHTML = `<tr><td colspan="${headers.length}" class="text-center py-3">No data found</td></tr>`;
                return;
            }

            rows.forEach(row => {
                const tr = document.createElement('tr');
                headers.forEach(th => {
                    const field = th.dataset.field, td = document.createElement('td');
                    if (th.dataset.checkbox === 'true') {
                        td.innerHTML = `<input type="checkbox" class="table-row-check" value="${escapeHTML(row.id)}">`;
                    } else if (th.dataset.html === 'true') {
                        td.innerHTML = row[field] ?? '';
                    } else {
                        td.textContent = row[field] ?? '';
                    }
                    tr.appendChild(td);
                });
                tbody.appendChild(tr);
            });
        }

        function renderFooter() {
            const pages = Math.max(1, Math.ceil(total / limit)), start = total ? ((page - 1) * limit + 1) : 0, end = Math.min(page * limit, total);
            wrapper.innerHTML = `
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <select class="form-select form-select-sm table-limit" style="width:auto">
                        ${[10,25,50,100].map(n => `<option value="${n}" ${limit === n ? 'selected' : ''}>${n}</option>`).join('')}
                    </select>
                    <span class="text-muted">Showing ${start} - ${end} of ${total}</span>
                    <button type="button" class="btn btn-sm btn-outline-secondary table-refresh"><i class="ti ti-refresh"></i></button>
                </div>
                <div class="btn-group">
                    <button type="button" class="btn btn-sm btn-outline-secondary table-prev" ${page <= 1 ? 'disabled' : ''}>Previous</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" disabled>${page} / ${pages}</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary table-next" ${page >= pages ? 'disabled' : ''}>Next</button>
                </div>`;

            wrapper.querySelector('.table-limit').addEventListener('change', function () {
                limit = parseInt(this.value); page = 1; load();
            });
            wrapper.querySelector('.table-refresh').addEventListener('click', load);
            wrapper.querySelector('.table-prev').addEventListener('click', () => { if (page > 1) { page--; load(); } });
            wrapper.querySelector('.table-next').addEventListener('click', () => { if (page < pages) { page++; load(); } });
        }

        async function load() {
            if (loading) return;
            loading = true;
            tbody.innerHTML = `<tr><td colspan="${headers.length}" class="text-center py-3">Loading...</td></tr>`;

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {'Content-Type':'application/json','X-CSRF-TOKEN':csrf,'Accept':'application/json'},
                    body: JSON.stringify({page, limit, search, sort_column:sortColumn, sort_direction:sortDirection, ...filters()})
                });
                if (!response.ok) throw new Error('Unable to load data');
                const result = await response.json();
                total = result.total ?? result.recordsFiltered ?? 0;
                if (page > Math.ceil(total / limit) && total > 0) page = Math.ceil(total / limit);
                renderRows(result.data || []);
                renderFooter();
                table.dispatchEvent(new CustomEvent('table:loaded', {detail:result}));
            } catch (error) {
                tbody.innerHTML = `<tr><td colspan="${headers.length}" class="text-center text-danger">${escapeHTML(error.message)}</td></tr>`;
                wrapper.innerHTML = '';
            } finally {
                loading = false;
            }
        }

        if (searchInput) searchInput.addEventListener('input', function () {
            clearTimeout(this.timer);
            this.timer = setTimeout(() => { search = this.value; page = 1; load(); }, 300);
        });

        Object.values(filterConfig).forEach(selector => document.querySelector(selector)?.addEventListener('change', () => { page = 1; load(); }));

        table.querySelectorAll('thead th[data-field]').forEach(th => {
            if (th.dataset.sortable === 'false') return;
            th.addEventListener('click', function () {
                sortDirection = sortColumn === this.dataset.field && sortDirection === 'asc' ? 'desc' : 'asc';
                sortColumn = this.dataset.field;
                table.querySelectorAll('thead th').forEach(h => h.classList.remove('sort-asc','sort-desc'));
                this.classList.add(sortDirection === 'asc' ? 'sort-asc' : 'sort-desc');
                page = 1; load();
            });
        });

        if (selectable) {
            table.addEventListener('change', e => {
                if (e.target.classList.contains('table-select-all')) {
                    tbody.querySelectorAll('.table-row-check').forEach(c => c.checked = e.target.checked);
                }
            });
        }

        table.reloadTable = load;
        table.getSelectedRows = selected;
        table.ajaxTableConfig = {url, csrf};
        load();
    });
});
