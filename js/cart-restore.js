jQuery(function($) {
    // This code runs only on single product pages
    if ($('body').hasClass('single-product')) {

        // Part 1: Save the selections when a user clicks "Add to Cart"
        $('form.cart').on('submit', function() {
            const productId = $(this).find('button[name="add-to-cart"]').val();
            if (productId) {
                const formData = $(this).serializeArray();
                // Store the form data in localStorage using the product ID as a key
                localStorage.setItem('product_selections_' + productId, JSON.stringify(formData));
                console.log('Saved selections for product ' + productId);
            }
        });

        // Part 2: Restore the selections when the page loads
        const urlParams = new URLSearchParams(window.location.search);
        // Check if the URL has "?restore_selections=true"
        if (urlParams.has('restore_selections')) {
            const productId = $('form.cart').find('button[name="add-to-cart"]').val();
            if (productId) {
                const savedData = localStorage.getItem('product_selections_' + productId);

                if (savedData) {
                    console.log('Found saved selections for product ' + productId);
                    const formData = JSON.parse(savedData);
                    const form = $('form.cart');

                    // Loop through each saved selection and apply it to the form
                    formData.forEach(function(item) {
                        const fieldName = item.name;
                        const fieldValue = item.value;
                        const $field = form.find(`[name="${fieldName}"]`);

                        if ($field.is(':radio')) {
                            form.find(`[name="${fieldName}"][value="${fieldValue}"]`).prop('checked', true);
                        } else if ($field.is(':checkbox')) {
                             form.find(`[name="${fieldName}"][value="${fieldValue}"]`).prop('checked', true);
                        } else { // For <select>, <input type="text">, <input type="number">, etc.
                            $field.val(fieldValue);
                        }
                    });
                    
                    // This is important: trigger an update for variable products to show correct price and image
                    form.trigger('check_variations');
                }
            }
        }
    }
});