jQuery(document).ready(function($) {
    // Add new mapping
    $('#add-idoxxy-mapping').on('click', function() {
        var newIndex = $('#idoxxy-mappings-wrapper .idoxxy-mapping-row').length;
        var newRow = $('#idoxxy-mapping-template').html().replace(/__INDEX__/g, newIndex);
        $('#idoxxy-mappings-wrapper').append(newRow);
    });

    // Remove mapping
    $('#idoxxy-mappings-wrapper').on('click', '.remove-idoxxy-mapping', function() {
        if (confirm('Please check if this mapping is not used in any user registration process. Are you sure you want to delete this mapping?')) {
            $(this).closest('.idoxxy-mapping-row').remove();
        }
    });
});
