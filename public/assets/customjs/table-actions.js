
document.addEventListener('click', async function (e) {
    const button = e.target.closest('[data-delete-url],[data-status-url],[data-bulk-url]');
    if (!button) return;

    const table = button.closest('table') || document.querySelector('table[data-ajax-table="true"]');
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
    const deleteAction = button.hasAttribute('data-delete-url');
    const statusAction = button.hasAttribute('data-status-url');
    const bulkAction = button.hasAttribute('data-bulk-url');
    let url = button.dataset.deleteUrl || button.dataset.statusUrl || button.dataset.bulkUrl;
    let payload = {};

    if (deleteAction) payload = {_method:'DELETE'};
    if (statusAction) payload = {status_id:button.dataset.status};
    if (bulkAction) payload = {ids:table?.getSelectedRows?.() || []};

    if (bulkAction && !payload.ids.length) {
        alert('Please select records first.');
        return;
    }

    const message = deleteAction ? 'Are you sure you want to delete this record?' : statusAction ? 'Confirm status change?' : 'Confirm bulk action?';
    const confirmed = window.Swal ? await Swal.fire({title:'Are you sure?',text:message,icon:'warning',showCancelButton:true,confirmButtonText:'Confirm'}).then(r=>r.isConfirmed) : confirm(message);
    if (!confirmed) return;

    try {
        const response = await fetch(url, {
            method:'POST',
            headers:{'X-CSRF-TOKEN':csrf,'Content-Type':'application/json','Accept':'application/json'},
            body:JSON.stringify(payload)
        });
        if (!response.ok) throw new Error('Action failed');
        const result = await response.json();
        if (!result.success) throw new Error(result.message || 'Action failed');

        if (window.Swal) Swal.fire({icon:'success',title:result.message || 'Successfully completed',timer:1500,showConfirmButton:false});
        else alert(result.message || 'Successfully completed');

        table?.reloadTable?.();
    } catch (error) {
        if (window.Swal) Swal.fire('Error',error.message,'error');
        else alert(error.message);
    }
});

document.addEventListener('submit', async function (e) {
    const form = e.target.closest('form[data-ajax-form="true"]');
    if (!form) return;
    e.preventDefault();

    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
    const submitButton = form.querySelector('[type="submit"]');
    if (submitButton) submitButton.disabled = true;

    try {
        const response = await fetch(form.action, {
            method:form.dataset.method || form.method || 'POST',
            headers:{'X-CSRF-TOKEN':csrf,'Accept':'application/json'},
            body:new FormData(form)
        });
        const result = await response.json();
        if (!response.ok || !result.success) throw new Error(result.message || 'Unable to save');

        if (window.Swal) Swal.fire({icon:'success',title:result.message || 'Saved successfully',timer:1500,showConfirmButton:false});
        else alert(result.message || 'Saved successfully');

        form.reset();
        const modal = form.closest('.modal');
        if (modal && window.bootstrap) bootstrap.Modal.getInstance(modal)?.hide();
        document.querySelectorAll('table[data-ajax-table="true"]').forEach(t => t.reloadTable?.());
    } catch (error) {
        if (window.Swal) Swal.fire('Error',error.message,'error');
        else alert(error.message);
    } finally {
        if (submitButton) submitButton.disabled = false;
    }
});
