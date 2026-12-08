window.HRO = {
    // Common AJAX request
    request(options = {}) {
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

    // Common Toast Notification
    toast(message, type = 'success') {
        const colors = {
            success: 'bg-success',
            error: 'bg-danger',
            warning: 'bg-warning',
            info: 'bg-info'
        };

        const icons = {
            success: 'ti ti-circle-check',
            error: 'ti ti-alert-circle',
            warning: 'ti ti-alert-triangle',
            info: 'ti ti-info-circle'
        };

        let container = $('#hroToastContainer');

        if (!container.length) {
            container = $('<div>', {
                id: 'hroToastContainer',
                class: 'toast-container position-fixed top-0 end-0 p-3',
                css: { zIndex: 1090 }
            }).appendTo('body');
        }

        const toast = $(`
            <div class="toast align-items-center border-0 text-white"
                role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex align-items-center">
                    <div class="toast-body d-flex align-items-center">
                        <i class="${icons[type] || icons.error} fs-20 me-2"></i>
                        <span class="toast-message"></span>
                    </div>
                    <button type="button"
                        class="btn-close btn-close-white me-2 m-auto"
                        data-bs-dismiss="toast"
                        aria-label="Close"></button>
                </div>
            </div>
        `).addClass(colors[type] || colors.error);

        toast.find('.toast-message').text(message);
        container.append(toast);

        const instance = new bootstrap.Toast(toast[0], {
            delay: type === 'error' ? 5000 : 3500
        });

        toast.on('hidden.bs.toast', function () {
            instance.dispose();
            toast.remove();
        });

        instance.show();
    },

    // SweetAlert confirmation
    confirm(options = {}) {
        const settings = {
            title: 'Are you sure?',
            text: 'Do you want to continue?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#f0592f',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, continue',
            cancelButtonText: 'Cancel',
            ...options
        };

        if (typeof Swal !== 'undefined') {
            return Swal.fire(settings).then(result => result.isConfirmed);
        }

        return Promise.resolve(
            window.confirm(settings.title + '\n' + settings.text)
        );
    },

    // Clear previous validation errors
    clearErrors(form) {
        const $form = $(form);

        $form.find('.is-invalid').removeClass('is-invalid');
        $form.find('.invalid-feedback').text('');
        $form.find('.hro-validation-summary').remove();
    },

    // Display Laravel validation errors
    showErrors(form, errors = {}) {
        const $form = $(form);
        const unmatchedErrors = [];
        let firstField = null;

        Object.entries(errors).forEach(([name, messages]) => {
            const fieldName = name.replace(/\.([^.]+)/g, '[$1]');
            const message = Array.isArray(messages) ? messages[0] : messages;

            const field = $form.find('[name]').filter(function () {
                return this.name === name ||
                    this.name === fieldName ||
                    this.name === name.split('.')[0] + '[]';
            }).first();

            if (!field.length || field.attr('type') === 'hidden') {
                unmatchedErrors.push(message);
                return;
            }

            field.addClass('is-invalid');

            let feedback = field.siblings('.invalid-feedback').first();

            if (!feedback.length) {
                feedback = $('<div>', {
                    class: 'invalid-feedback'
                }).insertAfter(field);
            }

            feedback.text(message);

            if (field[0].tomselect) {
                const wrapper = $(field[0].tomselect.wrapper);
                wrapper.addClass('is-invalid');
                feedback.insertAfter(wrapper);
            }

            if (!firstField && field.is(':visible')) {
                firstField = field;
            }
        });

        if (unmatchedErrors.length) {
            const summary = $('<div>', {
                class: 'alert alert-danger hro-validation-summary'
            });

            unmatchedErrors.forEach(message => {
                $('<div>').text(message).appendTo(summary);
            });

            const body = $form.find('.modal-body').first();
            (body.length ? body : $form).prepend(summary);
        }

        if (firstField) {
            firstField.trigger('focus');
        }
    },

    // Common AJAX error handler
    error(xhr, form = null) {
        const response = xhr.responseJSON || {};
        const message = response.message;

        switch (xhr.status) {
            case 0:
                if (xhr.statusText !== 'abort') {
                    this.toast('Network error. Please check your connection.', 'error');
                }
                break;

            case 400:
                this.toast(message || 'Invalid request.', 'error');
                break;

            case 401:
                this.toast('Your session has expired. Please log in again.', 'warning');
                break;

            case 403:
                this.toast(message || 'You are not authorized to perform this action.', 'error');
                break;

            case 404:
                this.toast(message || 'The requested record was not found.', 'error');
                break;

            case 409:
                this.toast(message || 'The record has changed or already exists.', 'warning');
                break;

            case 419:
                this.toast('Security token expired. Please refresh the page.', 'warning');
                break;

            case 422:
                if (form && response.errors) {
                    this.showErrors(form, response.errors);
                    this.toast('Please correct the validation errors.', 'warning');
                } else {
                    this.toast(message || 'Please check the submitted information.', 'warning');
                }
                break;

            case 429:
                this.toast('Too many requests. Please try again shortly.', 'warning');
                break;

            case 500:
                this.toast('Something went wrong on the server. Please try again.', 'error');
                break;

            default:
                this.toast(message || 'Something went wrong. Please try again.', 'error');
        }
    },

    // Common button loading state
    setLoading(button, loading = true, text = 'Processing...') {
        $(button).each(function () {
            const $button = $(this);

            if (loading) {
                if (!$button.data('hro-loading')) {
                    $button.data('hro-original-html', $button.html());
                    $button.data('hro-original-disabled', $button.prop('disabled'));
                }

                $button.data('hro-loading', true)
                    .prop('disabled', true)
                    .html(`
                        <span class="spinner-border spinner-border-sm me-1"
                            role="status" aria-hidden="true"></span>
                        ${$('<div>').text(text).html()}
                    `);
            } else if ($button.data('hro-loading')) {
                $button.prop('disabled', $button.data('hro-original-disabled'))
                    .html($button.data('hro-original-html'))
                    .removeData('hro-loading hro-original-html hro-original-disabled');
            }
        });
    },

    // Show Bootstrap modal
    showModal(selector) {
        const modal = document.querySelector(selector);

        if (modal) {
            bootstrap.Modal.getOrCreateInstance(modal).show();
        }
    },

    // Hide Bootstrap modal
    hideModal(selector) {
        const modal = document.querySelector(selector);

        if (modal) {
            bootstrap.Modal.getOrCreateInstance(modal).hide();
        }
    },

    // Refresh existing server-side table
    refreshTable(tableId) {
        if (!tableId) return;

        const tables = Array.isArray(tableId) ? tableId : [tableId];

        tables.forEach(id => {
            if (typeof window.reloadServerSideTable === 'function') {
                window.reloadServerSideTable(id.replace(/^#/, ''));
            }
        });
    },

    // Update statistics cards or other text elements
    updateStats(stats = {}, mapping = {}) {
        Object.entries(stats).forEach(([key, value]) => {
            if (mapping[key]) {
                $(mapping[key]).text(value ?? 0);
            }
        });
    },

    // Reset form including validation and Tom Select
    resetForm(form) {
        const element = $(form)[0];

        if (!element) return;

        element.reset();
        this.clearErrors(element);

        $(element).find('select').each(function () {
            if (this.tomselect) {
                this.tomselect.sync();
            }
        });
    },

    // Common AJAX form submission
    submitForm(form, options = {}) {
        const $form = $(form);
        const element = $form[0];

        if (!element || $form.data('submitting')) return;

        const buttons = $form.find('[type="submit"]');
        const data = new FormData(element);
        const method = (
            options.method ||
            data.get('_method') ||
            element.getAttribute('method') ||
            'POST'
        ).toUpperCase();

        if (method !== 'POST') {
            data.set('_method', method);
        }

        if (options.data) {
            Object.entries(options.data).forEach(([key, value]) => {
                data.delete(key);

                if (Array.isArray(value)) {
                    value.forEach(item => data.append(key + '[]', item));
                } else {
                    data.append(key, value ?? '');
                }
            });
        }

        this.clearErrors(element);
        $form.data('submitting', true);
        this.setLoading(buttons, true, options.loadingText || 'Saving...');

        return this.request({
            url: options.url || element.action,
            type: 'POST',
            data: data,
            processData: false,
            contentType: false
        }).done(response => {
            if (response.status === false) {
                this.toast(response.message || 'Unable to save the record.', 'error');
                return;
            }

            if (options.showToast !== false) {
                this.toast(
                    response.message || 'Saved successfully.',
                    response.type || 'success'
                );
            }

            if (options.modal) {
                this.hideModal(options.modal);
            }

            if (options.reset) {
                this.resetForm(element);
            }

            if (options.table) {
                this.refreshTable(options.table);
            }

            if (response.stats && options.stats) {
                this.updateStats(response.stats, options.stats);
            }

            if (typeof options.success === 'function') {
                options.success(response);
            }
        }).fail(xhr => {
            this.error(xhr, element);

            if (typeof options.error === 'function') {
                options.error(xhr);
            }
        }).always(() => {
            $form.data('submitting', false);
            this.setLoading(buttons, false);

            if (typeof options.complete === 'function') {
                options.complete();
            }
        });
    },

    // Common AJAX action: delete, status, approve, reject etc.
    action(options = {}) {
        const button = $(options.button || []);

        if (button.data('hro-action-running')) return;

        button.data('hro-action-running', true);

        const execute = () => {
            this.setLoading(button, true, options.loadingText || 'Processing...');

            return this.request({
                url: options.url,
                type: options.method || 'POST',
                data: options.data || {}
            }).done(response => {
                if (response.status === false) {
                    this.toast(response.message || 'Unable to complete the action.', 'error');
                    return;
                }

                if (options.showToast !== false) {
                    this.toast(
                        response.message || 'Action completed successfully.',
                        response.type || 'success'
                    );
                }

                if (options.table) {
                    this.refreshTable(options.table);
                }

                if (response.stats && options.stats) {
                    this.updateStats(response.stats, options.stats);
                }

                if (typeof options.success === 'function') {
                    options.success(response);
                }
            }).fail(xhr => {
                this.error(xhr);

                if (typeof options.error === 'function') {
                    options.error(xhr);
                }
            }).always(() => {
                button.removeData('hro-action-running');
                this.setLoading(button, false);

                if (typeof options.complete === 'function') {
                    options.complete();
                }
            });
        };

        if (options.confirm) {
            return this.confirm(options.confirm === true ? {} : options.confirm)
                .then(confirmed => {
                    if (confirmed) {
                        return execute();
                    }

                    button.removeData('hro-action-running');
                });
        }

        return execute();
    },

    // Debounce for search and filter operations
    debounce(callback, delay = 400) {
        let timer;

        return function (...args) {
            clearTimeout(timer);
            timer = setTimeout(() => callback.apply(this, args), delay);
        };
    }
};

HRO.bindCrud = function (options) {
    const namespace = '.hroCrud_' + options.table;

    // Add form
    if (options.addForm) {
        $(document)
            .off('submit' + namespace, options.addForm)
            .on('submit' + namespace, options.addForm, function (e) {
                e.preventDefault();

                HRO.submitForm(this, {
                    modal: options.addModal,
                    table: options.table,
                    reset: true,
                    stats: options.stats,
                    success: options.success
                });
            });
    }

    // Edit form
    if (options.editForm) {
        $(document)
            .off('submit' + namespace, options.editForm)
            .on('submit' + namespace, options.editForm, function (e) {
                e.preventDefault();

                HRO.submitForm(this, {
                    modal: options.editModal,
                    table: options.table,
                    stats: options.stats,
                    success: options.success
                });
            });
    }

    // Delete form
    if (options.deleteForm) {
        $(document)
            .off('submit' + namespace, options.deleteForm)
            .on('submit' + namespace, options.deleteForm, function (e) {
                e.preventDefault();

                const form = this;
                const $form = $(form);

                if ($form.data('confirming') || $form.data('submitting')) return;

                $form.data('confirming', true);

                HRO.confirm({
                    title: options.deleteTitle || 'Are you sure?',
                    text: options.deleteMessage || 'Do you want to delete this record?',
                    confirmButtonText: 'Yes, delete'
                }).then(confirmed => {
                    if (confirmed) {
                        HRO.submitForm(form, {
                            table: options.table,
                            loadingText: 'Deleting...',
                            stats: options.stats,
                            success: options.success
                        });
                    }
                }).finally(() => {
                    $form.removeData('confirming');
                });
            });
    }
};