
function confirmarExclusao() {
    return confirm('Tem certeza que deseja excluir este registro?');
}

function validarCategoria() {
    var nome = document.querySelector('input[name=nome]');
    if (!nome || nome.value.trim() === '') {
        alert('Informe o nome da categoria.');
        nome.focus();
        return false;
    }
    return true;
}

function validarTransacao() {
    var valorInput = document.querySelector('input[name=valor]');
    var dataInput = document.querySelector('input[name=data]');
    if (!valorInput || parseFloat(valorInput.value) <= 0) {
        alert('O valor deve ser maior que zero.');
        if (valorInput) valorInput.focus();
        return false;
    }
    if (!dataInput || dataInput.value === '') {
        alert('Informe a data da transação.');
        if (dataInput) dataInput.focus();
        return false;
    }
    return true;
}

function validarMeta() {
    var objetivo = document.querySelector('input[name=valor_objetivo]');
    var atual = document.querySelector('input[name=valor_atual]');
    if (!objetivo || parseFloat(objetivo.value) <= 0) {
        alert('O valor objetivo deve ser maior que zero.');
        if (objetivo) objetivo.focus();
        return false;
    }
    if (!atual || parseFloat(atual.value) < 0) {
        alert('O valor atual não pode ser negativo.');
        if (atual) atual.focus();
        return false;
    }
    return true;
}

document.addEventListener('DOMContentLoaded', function() {
    var cards = document.querySelector('.cards');
    if (cards) {
        var saldo = parseFloat(cards.getAttribute('data-saldo'));
        var saldoCard = document.querySelector('.card-saldo');
        if (saldoCard) {
            if (saldo > 0) {
                saldoCard.style.boxShadow = '0 0 24px rgba(34,197,94,0.55)';
            } else if (saldo < 0) {
                saldoCard.style.boxShadow = '0 0 24px rgba(239,68,68,0.55)';
            }
        }
    }
});
