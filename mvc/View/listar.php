
<?php
include __DIR__ . '/../bd/conexao.php';

$res = mysqli_query($conn, "
SELECT 
emprestimo_pro.livros.*,
gestao_comunicacao.tbcategoria.nome AS nome_categoria
FROM emprestimo_pro.livros
INNER JOIN gestao_comunicacao.tbcategoria
ON emprestimo_pro.livros.categoria = gestao_comunicacao.tbcategoria.id
");
if(!$res){
    die("Erro: " . mysqli_error($conn));
}

echo "<h2>Lista de Livros</h2>";
echo "<table border='1' cellpadding='10'>
        <tr>
            <th>Categoria</th>
            <th>Título</th>
            <th>Autor</th>
            <th>Quantidade</th>
            <th>Imagem</th>
            <th>PDF</th>
            <th>Editar</th>
            <th>Remover</th>
        </tr>";

while($row = mysqli_fetch_assoc($res)) {
    $img = !empty($row['imagem']) ? "uploads/" . $row['imagem'] : "uploads/placeholder.png";
    $pdf = !empty($row['pdf']) ? "uploads/" . $row['pdf'] : "uploads/placeholder.pdf";


     
    echo "<tr>
           <td>{$row['nome_categoria']}</td>
            <td>{$row['titulo']}</td>
            <td>{$row['autor']}</td>
            <td>{$row['quantidade']}</td>
            <td><img src='{$img}' width='100'></td>
<td>

    ".(!empty($row['pdf']) ? "<a href='{$pdf}' target='_blank'>Ler livro</a>" : "Sem PDF")."
</td>
            <td><a href='editar_livros.php?id={$row['id']}'><button>Editar</button></a></td>
            <td><a href='remover.php?id={$row['id']}' onclick=\"return confirm('Tem certeza que deseja remover este livro?');\"><button>Remover</button></a></td>
          </tr>";

          
}

echo "</table>";
echo "<br><a href='cadastrar_livros.php'><button>Cadastrar novo livro</button></a>";
?>