function parseNumber( value ) {
    return parseFloat( value.replaceAll( " ", "" ).replace( ",", "." ) ) || 0;
}

function formatNumber( value ) {
    return value.toLocaleString( "fi-FI", {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    } );
}

function updateTotal() {
    const totalElement = document.querySelector( "#order-total" );

    if( ! totalElement ) {
        return;
    }

    let total = 0;

    document.querySelectorAll( ".order-row" ).forEach( function( row ) {
        const quantity = parseNumber( row.querySelector( "[name='quantity[]']" ).value );
        const unitPrice = parseNumber( row.querySelector( "[name='unit_price[]']" ).value );
        const rowTotal = quantity * unitPrice;

        row.querySelector( ".row-total" ).textContent = formatNumber( rowTotal );

        total = total + rowTotal;
    } );

    totalElement.textContent = formatNumber( total );
}

document.addEventListener( "click", function( e ) {
    if( e.target.closest( "#add-row" ) ) {
        e.preventDefault();

        const row = document.querySelector( "#add-row-tr" );

        row.insertAdjacentHTML( "beforebegin", `
            <tr class="order-row">
                <td><input type="text" name="description[]" /></td>
                <td><input type="text" name="quantity[]" size="5" /></td>
                <td><input type="text" name="unit_price[]" size="5" /></td>
                <td class="number row-total">0,00</td>
                <td><a href="#" class="delete-row">Poista</a></td>
            </tr>
        ` );

        return;
    }

    if( e.target.closest( ".delete-row" ) ) {
        e.preventDefault();
        e.target.closest( "tr" ).remove();
        updateTotal();

        return;
    }
} );

document.addEventListener( "input", function( e ) {
    if( e.target.closest( ".order-row" ) ) {
        updateTotal();
    }
} );

updateTotal();