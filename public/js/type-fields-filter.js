(function () {
    'use strict';

    var config = window.AmoPointTypeFilter || {};
    var typeSelector = config.typeSelector || '[name="type_val"]';
    var fieldSelector = config.fieldSelector || 'input[name], select[name], textarea[name], button[name]';
    var rowSelector = config.rowSelector || 'p, .form-group, .field, .row, li, tr, div';

    function getTypeControl() {
        return document.querySelector(typeSelector);
    }

    function getSelectedValue(control) {
        if (!control) {
            return '';
        }

        if (control.matches('input[type="radio"], input[type="checkbox"]')) {
            var checked = document.querySelector('[name="' + control.name + '"]:checked');
            return checked ? checked.value : '';
        }

        return control.value || '';
    }

    function getFieldRow(field) {
        return field.closest(rowSelector) || field;
    }

    function applyFilter() {
        var control = getTypeControl();
        var selectedValue = getSelectedValue(control);

        document.querySelectorAll(fieldSelector).forEach(function (field) {
            if (field === control || field.name === (control && control.name)) {
                return;
            }

            var row = getFieldRow(field);
            row.hidden = !selectedValue || field.name.indexOf(selectedValue) === -1;
        });
    }

    document.addEventListener('change', function (event) {
        var control = getTypeControl();

        if (control && (event.target === control || event.target.name === control.name)) {
            applyFilter();
        }
    });

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', applyFilter);
    } else {
        applyFilter();
    }
})();
