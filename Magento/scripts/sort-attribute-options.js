/**
 * Sort the options of a product attribute from A to Z by their Admin label.
 * Works for dropdown, visual swatch and text swatch attributes.
 *
 * 1. Open Stores > Attributes > Product and edit the attribute.
 * 2. Wait until all options are visible.
 * 3. Paste this script into the browser console and press Enter.
 * 4. Check the order, then save the attribute.
 */
require(['jquery'], function ($) {
    var containers = [
        'tbody[data-role="options-container"]',
        'tbody[data-role="swatch-visual-options-container"]',
        'tbody[data-role="swatch-text-options-container"]'
    ].join(', ');

    // The Admin label is the field of store 0, for example option[value][12][0]
    function getLabel(row) {
        return $(row).find('input[name^="option"][name*="[value]"][name$="[0]"]').val() || '';
    }

    $(containers).each(function () {
        var $tbody = $(this);
        var rows = $tbody.children('tr').get();

        // numeric: true puts "9" before "10"
        rows.sort(function (a, b) {
            return getLabel(a).localeCompare(getLabel(b), undefined, { numeric: true, sensitivity: 'base' });
        });

        rows.forEach(function (row, index) {
            $(row).find('input[data-role="order"]').val(index + 1);
            $tbody.append(row);
        });

        if (rows.length) {
            console.log('Sorted ' + rows.length + ' options.');
        }
    });
});
