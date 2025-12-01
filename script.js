document.getElementById("loginForm").addEventListener("submit", function(event) {
    event.preventDefault(); // Impede o envio do formulário

    let username = document.getElementById("username").value.trim();
    let role = document.getElementById("role").value;

    if (username === "" || role === "") {
        alert("Por favor, preencha todos os campos!");
        return;
    }

    // Simulação de login bem-sucedido
    alert(`Bem-vindo, ${username}! Você entrou como ${role}.`);
});


function gerarCodigo() {
    return Math.floor(100000 + Math.random() * 900000);
}


function verifyCode() {
    let code = '';
    document.querySelectorAll('.code-inputs input').forEach(input => {
        code += input.value;
    });

    let clientes = JSON.parse(localStorage.getItem("clientes")) || [];
    
    let funcionario = clientes.find(cliente => cliente.codigo == code);

    if (funcionario) {
        alert("Código correto! Funcionário: " + funcionario.nome);
    } else {
        alert("Código inválido. Verifique com o supervisor.");
    }
}

function verifyCode() {
    let code = '';
    document.querySelectorAll('.code-inputs input').forEach(input => {
        code += input.value;
    });

    let formData = new FormData();
    formData.append("codigo", code);

    fetch("verificar_codigo.php", { method: "POST", body: formData })
        .then(response => response.json())
        .then(data => {
            if (data.status === "valido") {
                alert("Código correto! Funcionário: " + data.nome);
            } else {
                alert("Código inválido. Verifique com o supervisor.");
            }
        })
        .catch(error => console.error("Erro ao verificar código:", error));
}
