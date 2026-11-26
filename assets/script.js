document.addEventListener("DOMContentLoaded", function () {

    const formulario = document.getElementById("formCadastro");

    if (formulario) {

        formulario.addEventListener("submit", function (evento) {

            const senha = document.getElementById("senha").value;

            const confirmar = document.getElementById("confirmar").value;

            if (senha.length < 6) {

                evento.preventDefault();

                alert("A senha deve ter pelo menos 6 caracteres.");

            } else if (senha !== confirmar) {

                evento.preventDefault();

                alert("As senhas não coincidem.");

            }

        });

    }

});

document.addEventListener("DOMContentLoaded", function () {

    const formularios =
        document.querySelectorAll(".form-remover");

    formularios.forEach(function (formulario) {

        formulario.addEventListener("submit", function (evento) {

            const confirmar = confirm(
                "Deseja remover este perfume do carrinho?"
            );

            if (!confirmar) {

                evento.preventDefault();

            }

        });

    });

});

document.addEventListener("DOMContentLoaded", function () {

    const pagamentos =
        document.querySelectorAll('input[name="pagamento"]');

    const aviso =
        document.getElementById("avisoPagamento");

    pagamentos.forEach(function (opcao) {

        opcao.addEventListener("change", function () {

            if (aviso) {

                aviso.textContent =
                    "Pagamento simulado por " +
                    opcao.value +
                    ". Nenhuma cobrança real será realizada.";

            }

        });

    });

    const formulario =
        document.getElementById("formPagamento");

    if (formulario) {

        formulario.addEventListener("submit", function (evento) {

            if (!confirm("Deseja confirmar seu pedido?")) {

                evento.preventDefault();

            }

        });

    }

});

document.addEventListener("DOMContentLoaded", function () {

    const formularios =
        document.querySelectorAll(".form-excluir");

    formularios.forEach(function (formulario) {

        formulario.addEventListener("submit", function (evento) {

            if (!confirm("Deseja realmente excluir este perfume?")) {

                evento.preventDefault();

            }

        });

    });

});