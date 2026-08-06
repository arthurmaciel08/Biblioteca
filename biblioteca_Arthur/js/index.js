document.addEventListener("DOMContentLoaded", function () {
  const cpfInput = document.getElementById("cpf");
  const senha = document.getElementById("senha");
  const confirmarSenha = document.getElementById("confirmarSenha");
  const modalConfirmacao = document.getElementById("modal-confirmacao");
  const botaoCancelarExclusao = document.getElementById("cancelar-exclusao");
  const botaoConfirmarExclusao = document.getElementById("confirmar-exclusao");
  const botoesFecharModal = document.querySelectorAll("[data-modal-fechar]");

  if (cpfInput) {
    cpfInput.addEventListener("input", function (event) {
      let value = event.target.value.replace(/\D/g, "");

      if (value.length > 11) {
        value = value.slice(0, 11);
      }

      value = value.replace(/(\d{3})(\d)/, "$1.$2");
      value = value.replace(/(\d{3})(\d)/, "$1.$2");
      value = value.replace(/(\d{3})(\d{1,2})$/, "$1-$2");

      event.target.value = value;
      validarCpf();
    });

    cpfInput.addEventListener("blur", validarCpf);
  }

  if (senha) {
    senha.addEventListener("input", validarSenha);
  }

  if (confirmarSenha) {
    confirmarSenha.addEventListener("input", validarSenha);
  }

  if (botaoCancelarExclusao && modalConfirmacao) {
    botaoCancelarExclusao.addEventListener("click", function () {
      fecharModalConfirmacao(modalConfirmacao, botaoConfirmarExclusao);
    });
  }

  if (botoesFecharModal.length > 0 && modalConfirmacao) {
    botoesFecharModal.forEach(function (botaoFechar) {
      botaoFechar.addEventListener("click", function () {
        fecharModalConfirmacao(modalConfirmacao, botaoConfirmarExclusao);
      });
    });
  }

  document.addEventListener("keydown", function (event) {
    if (
      event.key === "Escape" &&
      modalConfirmacao &&
      !modalConfirmacao.hidden
    ) {
      fecharModalConfirmacao(modalConfirmacao, botaoConfirmarExclusao);
    }
  });
});

function handlePhone(event) {
  const input = event.target;
  input.value = phoneMask(input.value);
}

function phoneMask(value) {
  if (!value) {
    return "";
  }

  value = value.replace(/\D/g, "");
  value = value.replace(/(\d{2})(\d)/, "($1) $2");
  value = value.replace(/(\d)(\d{4})$/, "$1-$2");

  return value;
}

function validarSenha() {
  const senha = document.getElementById("senha");
  const confirmarSenha = document.getElementById("confirmarSenha");
  const resultado = document.getElementById("result-erro");

  if (!senha || !confirmarSenha || !resultado) {
    return;
  }

  if (confirmarSenha.value.length === 0) {
    confirmarSenha.classList.remove("input-erro", "input-sucesso");
    senha.classList.remove("input-sucesso");
    resultado.innerHTML = "";
    resultado.classList.remove("mensagem-erro", "mensagem-sucesso");
    return;
  }

  if (senha.value !== confirmarSenha.value) {
    resultado.innerHTML = "As senhas nao conferem";
    confirmarSenha.setCustomValidity("As senhas nao conferem");
    confirmarSenha.classList.add("input-erro");
    confirmarSenha.classList.remove("input-sucesso");
    senha.classList.remove("input-sucesso");
    resultado.classList.add("mensagem-erro");
    resultado.classList.remove("mensagem-sucesso");
    return;
  }

  resultado.innerHTML = "Senhas conferem";
  confirmarSenha.setCustomValidity("");
  senha.classList.add("input-sucesso");
  confirmarSenha.classList.remove("input-erro");
  confirmarSenha.classList.add("input-sucesso");
  resultado.classList.remove("mensagem-erro");
  resultado.classList.add("mensagem-sucesso");
}

function validarCpf() {
  const cpfInput = document.getElementById("cpf");
  const status = document.getElementById("cpf-status");

  if (!cpfInput || !status) {
    return;
  }

  const cpf = cpfInput.value.replace(/\D/g, "");

  if (cpf.length === 0) {
    cpfInput.classList.remove("input-erro", "input-sucesso");
    status.innerHTML = "";
    status.classList.remove("mensagem-erro", "mensagem-sucesso");
    cpfInput.setCustomValidity("");
    return;
  }

  if (cpf.length < 11) {
    cpfInput.classList.remove("input-sucesso");
    cpfInput.classList.add("input-erro");
    status.innerHTML = "Complete os 11 digitos do CPF";
    status.classList.add("mensagem-erro");
    status.classList.remove("mensagem-sucesso");
    cpfInput.setCustomValidity("CPF incompleto");
    return;
  }

  if (!cpfEhValido(cpf)) {
    cpfInput.classList.remove("input-sucesso");
    cpfInput.classList.add("input-erro");
    status.innerHTML = "CPF invalido";
    status.classList.add("mensagem-erro");
    status.classList.remove("mensagem-sucesso");
    cpfInput.setCustomValidity("CPF invalido");
    return;
  }

  cpfInput.classList.remove("input-erro");
  cpfInput.classList.add("input-sucesso");
  status.innerHTML = "CPF valido";
  status.classList.remove("mensagem-erro");
  status.classList.add("mensagem-sucesso");
  cpfInput.setCustomValidity("");
}

function cpfEhValido(cpf) {
  if (cpf.length !== 11 || /^(\d)\1{10}$/.test(cpf)) {
    return false;
  }

  let soma = 0;

  for (let i = 0; i < 9; i += 1) {
    soma += Number(cpf.charAt(i)) * (10 - i);
  }

  let digito1 = (soma * 10) % 11;

  if (digito1 === 10) {
    digito1 = 0;
  }

  if (digito1 !== Number(cpf.charAt(9))) {
    return false;
  }

  soma = 0;

  for (let i = 0; i < 10; i += 1) {
    soma += Number(cpf.charAt(i)) * (11 - i);
  }

  let digito2 = (soma * 10) % 11;

  if (digito2 === 10) {
    digito2 = 0;
  }

  return digito2 === Number(cpf.charAt(10));
}

function fecharModalConfirmacao(modalConfirmacao, botaoConfirmarExclusao) {
  modalConfirmacao.hidden = true;
  document.body.classList.remove("modal-aberto");

  if (botaoConfirmarExclusao) {
    botaoConfirmarExclusao.setAttribute("href", "#");
  }
}

function abrirModalExclusao(link) {
  const modalConfirmacao = document.getElementById("modal-confirmacao");
  const textoModalConfirmacao = document.getElementById(
    "modal-confirmacao-texto",
  );
  const botaoConfirmarExclusao = document.getElementById("confirmar-exclusao");
  const nomeUsuario = link.dataset.usuario || "este usuario";

  if (!modalConfirmacao || !textoModalConfirmacao || !botaoConfirmarExclusao) {
    return window.confirm(`Tem certeza que deseja excluir ${nomeUsuario}?`);
  }

  textoModalConfirmacao.textContent = `Tem certeza que deseja excluir ${nomeUsuario}? Essa ação não pode ser desfeita.`;
  botaoConfirmarExclusao.setAttribute("href", link.getAttribute("href"));
  modalConfirmacao.hidden = false;
  document.body.classList.add("modal-aberto");

  return false;
}

// Upload de arquivo customizado
document.addEventListener("DOMContentLoaded", function () {
  const uploadArea = document.getElementById("uploadArea");
  const fileInput = document.getElementById("foto");
  const fileName = document.getElementById("fileName");

  if (!uploadArea || !fileInput) return;

  // Clique para selecionar arquivo
  uploadArea.addEventListener("click", () => fileInput.click());

  // Mudança de arquivo
  fileInput.addEventListener("change", handleFileSelect);

  // Drag and drop
  uploadArea.addEventListener("dragover", (e) => {
    e.preventDefault();
    uploadArea.classList.add("drag-over");
  });

  uploadArea.addEventListener("dragleave", () => {
    uploadArea.classList.remove("drag-over");
  });

  uploadArea.addEventListener("drop", (e) => {
    e.preventDefault();
    uploadArea.classList.remove("drag-over");

    const files = e.dataTransfer.files;
    if (files.length > 0) {
      fileInput.files = files;
      handleFileSelect({ target: fileInput });
    }
  });
});

function handleFileSelect(event) {
  const fileInput = event.target;
  const fileName = document.getElementById("fileName");

  if (fileInput.files && fileInput.files[0]) {
    const file = fileInput.files[0];
    const maxSize = 5 * 1024 * 1024; // 5MB

    if (!file.type.startsWith("image/")) {
      fileName.textContent = "❌ Por favor, selecione uma imagem válida";
      fileName.classList.add("show");
      fileInput.value = "";
      return;
    }

    if (file.size > maxSize) {
      fileName.textContent = "❌ A imagem é muito grande (máx. 5MB)";
      fileName.classList.add("show");
      fileInput.value = "";
      return;
    }

    fileName.textContent = `✓ ${file.name} (${(file.size / 1024).toFixed(2)} KB)`;
    fileName.classList.add("show");
  }
}
