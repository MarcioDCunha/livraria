function goBack() {
    window.history.back();
}
$(document).ready(function($) {
    $('.select-many').multiselect();
    $(".money").maskMoney({
        allowNegative: false,
        thousands: '',
        decimal: '.',
        affixesStay: false
    });
    $('#semestre').mask('9999.9');
    $('.num-limit').mask('?9999');
    $('#agencia').mask('9999-9');
    $('#conta').mask('999999999-9');
    $('.cnpj').mask('99.999.999/9999-99');

    $('.percent').keyup(function(e) {
        value = $(this).val();
        if (value < 0) $(this).val(0);
        if (value > 100) $(this).val(100);
        this.value = this.value.replace(/[^0-9\.]/g, '');
    });

    $('.value-field').attr("step", 'any');
    $('.value-field').attr("disabled", 'disabled');
    if ($('.value-radio:checked').val() == 1) {
        $('.lbl-valor').text('R$');
    } else {
        $('.lbl-valor').text('%');
    }
});
$('.value-radio').click(function() {
    $('.value-field').removeAttr("disabled", 'disabled');
    $(".money").maskMoney({
        allowNegative: false,
        thousands: '',
        decimal: '.',
        affixesStay: false
    });
    if ($('.value-radio:checked').val() == 1) {
        $('.lbl-valor').text('R$');
    } else {
        $('.lbl-valor').text('%');
    }
    if (this.checked && this.value == 1) {
        $('.value-field').removeClass("percent");
        $('.value-field').addClass("money");
        $('.value-field').attr("type", 'text');
        $(".money").maskMoney({
            allowNegative: false,
            thousands: '',
            decimal: '.',
            affixesStay: false
        });
    } else {
        $('.value-field').removeClass("money");
        $('.value-field').addClass("percent");
        $('.value-field').attr("type", 'number');
        $(".value-field").maskMoney('destroy');
        $(".value-field").val('');
        $('.percent').keyup(function(e) {
            value = $('.percent').val();
            if (value < 0) $('.percent').val(0);
            if (value > 100) $('.percent').val(100);
            this.value = this.value.replace(/[^0-9\.]/g, '');
        });
    }
});
var link = "<i class='fa fa-calendar' aria-hidden='true'></i>";
$(document).ready(function() {
    $('.input-datepicker').datepicker({
        dateFormat: "dd/mm/yy", //Ano com quatro digitos
        language: "pt-BR",
        dayNames: ['Domingo','Segunda','Terça','Quarta','Quinta','Sexta','Sábado'],
        dayNamesMin: ['Dom','Seg','Ter','Qua','Qui','Sex','Sáb','Dom'],
        dayNamesShort: ['Dom','Seg','Ter','Qua','Qui','Sex','Sáb','Dom'],
        monthNames: ['Janeiro','Fevereiro','Março','Abril','Maio','Junho','Julho','Agosto','Setembro','Outubro','Novembro','Dezembro'],
        monthNamesShort: ['Jan','Fev','Mar','Abr','Mai','Jun','Jul','Ago','Set','Out','Nov','Dez'],
        nextText: 'Próximo',
        prevText: 'Anterior',
        multidate: false,
        showOn: "button",
        /* buttonImage: link,*/
        buttonImage: "/cprmr/img/calendar_little.jpg",
        buttonImageOnly: true,
        buttonText: "Selecione a Data"
    });
});



function validarCNPJ(cnpj) {
    cnpj = cnpj.replace(/[^\d]+/g, '');
    if (cnpj == '') return false;
    if (cnpj.length != 14) return false;
    // Elimina CNPJs invalidos conhecidos
    if (cnpj == "00000000000000" || cnpj == "11111111111111" || cnpj == "22222222222222" || cnpj == "33333333333333" || cnpj == "44444444444444" || cnpj == "55555555555555" || cnpj == "66666666666666" || cnpj == "77777777777777" || cnpj == "88888888888888" || cnpj == "99999999999999") return false;
    // Valida DVs
    tamanho = cnpj.length - 2
    numeros = cnpj.substring(0, tamanho);
    digitos = cnpj.substring(tamanho);
    soma = 0;
    pos = tamanho - 7;
    for (i = tamanho; i >= 1; i--) {
        soma += numeros.charAt(tamanho - i) * pos--;
        if (pos < 2) pos = 9;
    }
    resultado = soma % 11 < 2 ? 0 : 11 - soma % 11;
    if (resultado != digitos.charAt(0)) return false;
    tamanho = tamanho + 1;
    numeros = cnpj.substring(0, tamanho);
    soma = 0;
    pos = tamanho - 7;
    for (i = tamanho; i >= 1; i--) {
        soma += numeros.charAt(tamanho - i) * pos--;
        if (pos < 2) pos = 9;
    }
    resultado = soma % 11 < 2 ? 0 : 11 - soma % 11;
    if (resultado != digitos.charAt(1)) return false;
    return true;
}



$(document).ready(function($) {
    $('.select-many').multiselect();
    //$('.container.clearfix').addClass('content-container');
    $(".money").maskMoney({
        allowNegative: false,
        thousands: '',
        decimal: '.',
        affixesStay: false
    });
    $('#semestre').mask('9999.9');
    $('.num-limit').mask('?9999');
    $('#agencia').mask('9999-9');
    $('#conta').mask('999999999-9');
    $('.percent').keyup(function(e) {
        value = $(this).val();
        if (value < 0) $(this).val(0);
        if (value > 100) $(this).val(100);
        this.value = this.value.replace(/[^0-9\.]/g, '');
    });
    $(".telefone").mask("(99) 9999-9999?9").focusout(function(event) {
        var target, phone, element;
        target = (event.currentTarget) ? event.currentTarget : event.srcElement;
        phone = target.value.replace(/\D/g, '');
        element = $(target);
        element.unmask();
        if (phone.length > 10) {
            element.mask("(99) 99999-999?9");
        } else {
            element.mask("(99) 9999-9999?9");
        }
    });
    $('.value-field').attr("step", 'any');
    $('.value-field').attr("disabled", 'disabled');
    if ($('.value-radio:checked').val() == 1) {
        $('.lbl-valor').text('R$');
    } else {
        $('.lbl-valor').text('%');
    }
});

$(document).ready(function(){
    $(window).scroll(function(){
        if ($(this).scrollTop() > 100) {
            $('a[href="#top"]').fadeIn();
        } else {
            $('a[href="#top"]').fadeOut();
        }
    });

    $('a[href="#top"]').click(function(){
        $('html, body').animate({scrollTop : 0},800);
        return false;
    });
});


