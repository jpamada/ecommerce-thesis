<script>
$(document).ready(function() {
    $("#searchBar").on("keyup", function() {
        var searchText = $(this).val().toLowerCase();
        $(".product-container").filter(function() {
            var content = $(this).find('.name').text().toLowerCase() + ' ' + $(this).find('.category').text().toLowerCase();
            $(this).toggle(content.indexOf(searchText) !== -1);
        });
    });

    $(".category-btn").on("click", function() {
        var category = $(this).attr("data-category").toLowerCase();
        $(".product-container").filter(function() {
            var productCategory = $(this).find('.category').text().toLowerCase();
            $(this).toggle(productCategory === category); 
        });
    });
});
</script>