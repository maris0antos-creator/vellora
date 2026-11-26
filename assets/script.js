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