<?php include 'view/include/cabecalho.php'; ?>

<h2>Lista de Usuários Cadastrados</h2>

<table class="tabela-relatorio">
    <thead class="cabecalho-tabela">
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>E-mail</th>
            <th>Telefone</th>
            <th>Cpf</th>
            <th class="coluna-acoes">Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php if (isset($lista)):
            foreach ($lista as $u): ?>
        <tr>
            <td class="celula-id">#<?= $u['id_usuario'] ?></td>
            <td class="celula-nome"><?= htmlspecialchars($u['nome_usuario']) ?></td>
            <td class="celula-email"><?= htmlspecialchars($u['email']) ?></td>
            <td class="celula-telefone"><?= htmlspecialchars($u['telefone']) ?></td> 
            <td class="celula-cpf"><?= htmlspecialchars($u['cpf']) ?></td> 
            <td class="celula-acoes">
                <a
                    href="index.php?page=usuario&action=excluir&id=<?= $u['id_usuario'] ?>"
                    class="excluir"
                >
                    Excluir
                </a>
                <a 
                    href="index.php?page=usuario&action=editar&id=<?= $u['id_usuario'] ?>"
                >
                    Editar
                </a>
            </td>
            
        </tr>

                <?php endforeach;
        endif; ?>
    </tbody>
</table>

<div class="modal-confirmacao" id="modal-confirmacao" hidden>
    <div class="modal-confirmacao__backdrop" data-modal-fechar></div>
    <div class="modal-confirmacao__card" role="dialog" aria-modal="true" aria-labelledby="modal-confirmacao-titulo">
        <span class="modal-confirmacao__badge">Atenção</span>
        <h3 class="modal-confirmacao__titulo" id="modal-confirmacao-titulo">Confirmar exclusão</h3>
        <p class="modal-confirmacao__texto" id="modal-confirmacao-texto">
            Tem certeza que deseja excluir este usuário?
        </p>
        <div class="modal-confirmacao__acoes">
            <button type="button" class="modal-confirmacao__botao modal-confirmacao__botao--secundario" id="cancelar-exclusao">
                Cancelar
            </button>
            <a href="#" class="modal-confirmacao__botao modal-confirmacao__botao--perigo" id="confirmar-exclusao">
                Excluir agora
            </a>
        </div>
    </div>
</div>

<?php include 'view/include/rodape.php'; ?>
