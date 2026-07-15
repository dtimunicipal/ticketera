$(document).ready(function(){
    /*GENERA TOOLTIP */
    $('[data-bs-toggle="tooltip"]').tooltip();

    /*MUESTRA BTN IR A PAGAR Y FINALIZAR COMPRA*/
    $('input[name="medioPago"]').click(function(){
        $('#btnIrAlPago').prop('disabled',false);
        $('#btnIrAlPago').removeClass('btn-outline-dark');
        $('#btnIrAlPago').addClass('btn-dark');
    });
   
    $('#aceptaTerminos').change(function() {
        if ($(this).is(':checked')) {
            $('#btnFinalizaCompra').prop('disabled',false);
            $('#btnFinalizaCompra').removeClass('btn-outline-dark');
            $('#btnFinalizaCompra').addClass('btn-dark');
        } else {
            $('#btnFinalizaCompra').prop('disabled',true);
            $('#btnFinalizaCompra').removeClass('btn-dark');
            $('#btnFinalizaCompra').addClass('btn-outline-dark');
        }
        });

    /*ACTIVA LA OPCION OTRO MONTO EN DONACIONES */
    const radios = document.querySelectorAll('input[name="donacion"]');
    const inputTexto = document.getElementById('otromonto');

    radios.forEach(radio => {
        radio.addEventListener('change', (event) => {
            // Si el radio seleccionado es el que tiene el ID "activarInput"
            if (event.target.id === 'radio5') {
                inputTexto.disabled = false; // Se activa
                inputTexto.focus();        // Opcional: pone el foco en el campo
            } else {
                inputTexto.disabled = true;  // Se desactiva para cualquier otra opción
                inputTexto.value = "";       // Opcional: limpia el texto si se desactiva
            }
        });  
    });

    $('#aceptaterminosdonaciones').change(function() {
        if ($(this).is(':checked')) {
            $('#webpay').prop('disabled',false);
            $('#mercadopago').prop('disabled',false);
            // $('#btnIrAlPago').prop('disabled',false);
            // $('#btnIrAlPago').removeClass('btn-outline-dark');
            // $('#btnIrAlPago').addClass('btn-dark');
        } else {
            $('#webpay').prop('checked',false);
            $('#mercadopago').prop('checked',false);
            $('#webpay').prop('disabled',true);
            $('#mercadopago').prop('disabled',true);
            $('#btnIrAlPago').prop('disabled',true);
            $('#btnIrAlPago').removeClass('btn-dark');
            $('#btnIrAlPago').addClass('btn-outline-dark');
        }
        });



});