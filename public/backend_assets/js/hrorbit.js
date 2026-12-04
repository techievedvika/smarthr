window.HRO = {
    request(options) {
        return $.ajax({
            dataType: 'json',
            ...options,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Accept': 'application/json',
                ...options.headers
            }
        });
    },

    toast(message, type = 'success') {
        let container = $('#hroToastContainer');

        if (!container.length) {
            container = $('<div>', {
                id: 'hroToastContainer',
                class: 'toast-container position-fixed top-0 end-0 p-3',
                css: { zIndex: 1090 }
            }).appendTo('body');
        }

        const toast = $(`
            <div class="toast align-items-center border-0 text-white" role="alert">
                <div class="d-flex">
                    <div class="toast-body"></div>
                    <button type="button"
                        class="btn-close btn-close-white me-2 m-auto"
                        data-bs-dismiss="toast"></button>
                </div>
            </div>
        `).addClass(type === 'success' ? 'bg-success' : 'bg-danger');

        toast.find('.toast-body').text(message);
        container.append(toast);

        const instance = new bootstrap.Toast(toast[0], { delay: 3500 });
        toast.on('hidden.bs.toast', function () {
            instance.dispose();
            toast.remove();
        });
        instance.show();
    },

    clearErrors(form) {
        $(form).find('.is-invalid').removeClass('is-invalid');
        $(form).find('.invalid-feedback').text('');
    },

    showErrors(form, errors) {
        Object.entries(errors).forEach(([name, messages]) => {
            const field = $(form).find('[name]').filter(function () {
                return this.name === name;
            }).first();

            if (!field.length) return;

            field.addClass('is-invalid');

            let feedback = field.siblings('.invalid-feedback').first();

            if (!feedback.length) {
                feedback = $('<div class="invalid-feedback"></div>').insertAfter(field);
            }

            feedback.text(messages[0]);
        });
    },

    error(xhr, form = null) {
        if (xhr.status === 422 && form && xhr.responseJSON?.errors) {
            this.showErrors(form, xhr.responseJSON.errors);
        } else if (xhr.status === 401) {
            this.toast('Your session has expired. Please log in again.', 'error');
        } else if (xhr.status === 419) {
            this.toast('Security token expired. Please refresh the page.', 'error');
        } else {
            this.toast(xhr.responseJSON?.message || 'Something went wrong.', 'error');
        }
    },

    submitForm(form, options = {}) {
        const $form = $(form);
        const button = $form.find('[type="submit"]');
        const original = button.html();
        const data = new FormData(form);

        if ($form.data('submitting')) return;

        this.clearErrors(form);
        $form.data('submitting', true);
        button.prop('disabled', true).html('Saving...');

        const method = (options.method || form.method || 'POST').toUpperCase();

        if (method !== 'POST') {
            data.set('_method', method);
        }

        return this.request({
            url: options.url || form.action,
            type: 'POST',
            data: data,
            processData: false,
            contentType: false
        }).done(response => {
            if (response.status === false) {
                this.toast(response.message || 'Unable to save.', 'error');
                return;
            }

            this.toast(response.message || 'Saved successfully.');

            if (options.modal) {
                const modal = document.querySelector(options.modal);
                if (modal) bootstrap.Modal.getOrCreateInstance(modal).hide();
            }

            if (options.table && window.reloadServerSideTable) {
                reloadServerSideTable(options.table);
            }

            if (typeof options.success === 'function') {
                options.success(response);
            }
        }).fail(xhr => {
            this.error(xhr, form);
        }).always(() => {
            $form.data('submitting', false);
            button.prop('disabled', false).html(original);
        });
    }
};