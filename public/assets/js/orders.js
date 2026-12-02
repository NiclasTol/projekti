document.addEventListener( "click", function( e ) {
    if( e.target.closest( "#add-row")) {
         e.preventDefault();

        const row = document.querySelector( "#add-row-tr" );
  

        row.insertAdjacentHTML( "beforebegin", ` 
            <tr class="order-row">
                <td><input type="text" name="description[]" /></td>
                <td><input type="text" name="quantity[]" size="5" /></td>
                <td><input type="text" name="unit_price[]" size="5" /></td>
                <td><a href="#" class="delete-row">Poista</a></td>
            </tr>
        ` );

        return;
     }

    if( e.target.closest( ".delete-row" ) ) {
        e.preventDefault();
         e.target.closest( "tr" ).remove();

         return;
    }
} );