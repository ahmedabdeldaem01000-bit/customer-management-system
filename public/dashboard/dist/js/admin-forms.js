/*
 * Admin forms: searchable selects, image drop zones and a designed empty
 * state for tables. Plain JS, no build step. Select2 is loaded only when the
 * page actually has a select, so other pages stay light.
 */
(function () {
    'use strict';

    var SELECT2_CSS = '/dashboard/plugins/select2/css/select2.min.css';
    var SELECT2_JS = '/dashboard/plugins/select2/js/select2.min.js';

    function loadScript(src) {
        return new Promise(function (resolve, reject) {
            var s = document.createElement('script');
            s.src = src;
            s.onload = resolve;
            s.onerror = reject;
            document.head.appendChild(s);
        });
    }

    function loadStyle(href) {
        if (document.querySelector('link[href="' + href + '"]')) {
            return;
        }
        var l = document.createElement('link');
        l.rel = 'stylesheet';
        l.href = href;
        document.head.appendChild(l);
    }

    function initSelects() {
        var selects = document.querySelectorAll('.content form select.form-control:not([multiple])');
        if (!selects.length) {
            return;
        }

        loadStyle(SELECT2_CSS);

        loadScript(SELECT2_JS).then(function () {
            if (!window.jQuery || !jQuery.fn.select2) {
                return;
            }
            jQuery(selects).each(function () {
                var $el = jQuery(this);
                if ($el.data('select2')) {
                    return;
                }
                $el.select2({
                    width: '100%',
                    placeholder: $el.data('placeholder') || $el.find('option[value=""]').text() || 'Choose...',
                    allowClear: !$el.prop('required'),
                    language: {
                        noResults: function () {
                            return 'No matches';
                        },
                        searching: function () {
                            return 'Searching...';
                        }
                    }
                });
            });
        }).catch(function () {
            /* Select2 missing: the plain select still works. */
        });
    }

    function buildImageField(field) {
        var input = field.querySelector('input[type="file"]');
        if (!input || field.dataset.ready) {
            return;
        }
        field.dataset.ready = '1';

        var existing = field.dataset.preview || '';
        var maxMb = parseFloat(field.dataset.maxMb || '4');
        var accept = (input.getAttribute('accept') || 'image/*').split(',').map(function (s) {
            return s.trim();
        });

        var inner = document.createElement('div');
        inner.className = 'image-field__inner';

        var preview = document.createElement('img');
        preview.className = 'image-field__preview';
        preview.alt = 'Preview';
        if (existing) {
            preview.src = existing;
        }

        var copy = document.createElement('div');
        copy.className = 'image-field__copy';
        copy.innerHTML =
            '<p class="image-field__title">Drop an image here</p>' +
            '<p class="image-field__hint">or click to choose · JPG, PNG or WebP · up to ' + maxMb + ' MB</p>';

        var actions = document.createElement('div');
        actions.className = 'image-field__actions';

        var choose = document.createElement('button');
        choose.type = 'button';
        choose.className = 'btn btn-sm btn-primary';
        choose.textContent = 'Choose image';

        var remove = document.createElement('button');
        remove.type = 'button';
        remove.className = 'btn btn-sm btn-light border';
        remove.textContent = 'Remove';
        remove.style.display = existing ? 'inline-block' : 'none';

        actions.appendChild(choose);
        actions.appendChild(remove);

        var error = document.createElement('p');
        error.className = 'image-field__error';

        copy.appendChild(actions);
        inner.appendChild(preview);
        inner.appendChild(copy);
        field.appendChild(inner);
        field.appendChild(error);

        if (!existing) {
            preview.style.display = 'none';
        }

        function fail(message) {
            error.textContent = message;
            error.classList.add('is-visible');
            input.value = '';
        }

        function acceptFile(file) {
            error.classList.remove('is-visible');

            var okType = accept.some(function (rule) {
                if (rule === 'image/*') {
                    return file.type.indexOf('image/') === 0;
                }
                return file.type === rule;
            });

            if (!okType) {
                fail('That file is not an image.');
                return;
            }

            if (file.size > maxMb * 1024 * 1024) {
                fail('The image is larger than ' + maxMb + ' MB.');
                return;
            }

            var reader = new FileReader();
            reader.onload = function (event) {
                preview.src = event.target.result;
                preview.style.display = 'block';
                remove.style.display = 'inline-block';
                copy.querySelector('.image-field__title').textContent = file.name;
            };
            reader.readAsDataURL(file);
        }

        choose.addEventListener('click', function () {
            input.click();
        });

        field.addEventListener('click', function (event) {
            if (event.target === field) {
                input.click();
            }
        });

        remove.addEventListener('click', function () {
            input.value = '';
            preview.removeAttribute('src');
            preview.style.display = 'none';
            remove.style.display = 'none';
            copy.querySelector('.image-field__title').textContent = 'Drop an image here';
        });

        input.addEventListener('change', function () {
            if (input.files && input.files[0]) {
                acceptFile(input.files[0]);
            }
        });

        ['dragenter', 'dragover'].forEach(function (type) {
            field.addEventListener(type, function (event) {
                event.preventDefault();
                field.classList.add('is-dragging');
            });
        });

        ['dragleave', 'drop'].forEach(function (type) {
            field.addEventListener(type, function (event) {
                event.preventDefault();
                field.classList.remove('is-dragging');
            });
        });

        field.addEventListener('drop', function (event) {
            var file = event.dataTransfer && event.dataTransfer.files && event.dataTransfer.files[0];
            if (!file) {
                return;
            }
            var transfer = new DataTransfer();
            transfer.items.add(file);
            input.files = transfer.files;
            acceptFile(file);
        });
    }

    function initEmptyTables() {
        document.querySelectorAll('.content table.table').forEach(function (table) {
            var body = table.querySelector('tbody');
            if (!body || body.querySelector('tr')) {
                return;
            }
            var columns = table.querySelectorAll('thead th').length || 1;
            var row = document.createElement('tr');
            var cell = document.createElement('td');
            cell.colSpan = columns;
            cell.innerHTML =
                '<div class="table-empty">' +
                '<svg viewBox="0 0 24 24" fill="none" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">' +
                '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 10h18"/><path d="M9 10v10"/></svg>' +
                '<strong>Nothing here yet</strong>' +
                '<span>The first row you add will show up in this table.</span>' +
                '</div>';
            row.appendChild(cell);
            body.appendChild(row);
        });
    }

    function wrapPlainFileInputs() {
        document.querySelectorAll('.content form input[type="file"]').forEach(function (input) {
            if (input.closest('.image-field')) {
                return;
            }

            var field = document.createElement('div');
            field.className = 'image-field';

            var form = input.closest('form');
            var shown = form ? form.querySelector('img[src*="/storage/"]') : null;
            if (shown && shown.getAttribute('src')) {
                field.dataset.preview = shown.getAttribute('src');
            }

            input.parentNode.insertBefore(field, input);
            field.appendChild(input);

            // AdminLTE wraps the input in a custom-file block; its label
            // ("Upload Image" / "Browse") would sit on top of the new drop
            // zone, so drop it and let the wrapper size to the field.
            var label = field.parentNode ? field.parentNode.querySelector('.custom-file-label') : null;
            if (label) {
                label.style.display = 'none';
            }
            var chrome = field.closest('.custom-file');
            if (chrome) {
                chrome.style.display = 'contents';
            }

            buildImageField(field);
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        initSelects();
        document.querySelectorAll('.image-field').forEach(buildImageField);
        wrapPlainFileInputs();
        initEmptyTables();
    });
})();
