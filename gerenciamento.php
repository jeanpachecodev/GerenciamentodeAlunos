<?php
session_start();

define("TOTAL_AULAS", 100);

/* Inicializa o array de alunos */
if (!isset($_SESSION['alunos'])) {
    $_SESSION['alunos'] = [];
}

/* ===== FUNÇÕES ===== */

function calcularMedia($a) {
    return ($a['nota1'] + $a['nota2']) / 2;
}

function calcularFrequencia($faltas) {
    return ((TOTAL_AULAS - $faltas) / TOTAL_AULAS) * 100;
}

function situacaoAluno($a) {
    $media = calcularMedia($a);
    $freq = calcularFrequencia($a['faltas']);

    if ($media >= 7 && $freq >= 75) {
        return "Aprovado";
    }
    return "Reprovado";
}

/* ===== AÇÕES ===== */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Cadastrar aluno
    if (isset($_POST['cadastrar'])) {
        $_SESSION['alunos'][] = [
            'matricula' => $_POST['matricula'],
            'nome'      => $_POST['nome'],
            'nota1'     => (float)$_POST['nota1'],
            'nota2'     => (float)$_POST['nota2'],
            'faltas'    => (int)$_POST['faltas']
        ];
    }

    // Excluir aluno
    if (isset($_POST['excluir'])) {
        unset($_SESSION['alunos'][$_POST['index']]);
        $_SESSION['alunos'] = array_values($_SESSION['alunos']);
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Alunos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Sistema de Gerenciamento de Alunos</h1>

    <h2>Cadastrar Aluno</h2>

    <form method="post">
        <input type="text" name="matricula" placeholder="Matrícula" required>
        <input type="text" name="nome" placeholder="Nome" required>
        <input type="number" name="nota1" step="0.1" placeholder="Nota 1" required>
        <input type="number" name="nota2" step="0.1" placeholder="Nota 2" required>
        <input type="number" name="faltas" placeholder="Faltas" required>
        <button type="submit" name="cadastrar">Cadastrar</button>
    </form>

    <h2>Lista de Alunos</h2>

    <table>
        <thead>
            <tr>
                <th>Matrícula</th>
                <th>Nome</th>
                <th>Média</th>
                <th>Frequência</th>
                <th>Situação</th>
                <th>Ação</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($_SESSION['alunos'] as $i => $aluno): ?>
            <?php
                $media = calcularMedia($aluno);
                $freq = calcularFrequencia($aluno['faltas']);
                $situacao = situacaoAluno($aluno);
            ?>
            <tr>
                <td><?= $aluno['matricula'] ?></td>
                <td><?= $aluno['nome'] ?></td>
                <td><?= number_format($media, 2) ?></td>
                <td><?= number_format($freq, 0) ?>%</td>
                <td class="<?= $situacao == 'Aprovado' ? 'status-aprovado' : 'status-reprovado' ?>">
                    <?= $situacao ?>
                </td>
                <td>
                    <form method="post" style="display:inline;">
                        <input type="hidden" name="index" value="<?= $i ?>">
                        <button class="btn-excluir" name="excluir">Excluir</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Resumo da Turma</h2>

    <div class="resumo">
        <div class="card">
            Total de Alunos
            <span><?= count($_SESSION['alunos']) ?></span>
        </div>

        <div class="card">
            Aprovados
            <span>
                <?= count(array_filter($_SESSION['alunos'], fn($a) => situacaoAluno($a) == 'Aprovado')) ?>
            </span>
        </div>

        <div class="card">
            Reprovados
            <span>
                <?= count(array_filter($_SESSION['alunos'], fn($a) => situacaoAluno($a) == 'Reprovado')) ?>
            </span>
        </div>
    </div>

</div>

</body>
</html>