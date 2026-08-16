<?php
$nome = $_POST['nome1'];
$idade = $_POST['idade2'];
$profissao = $_POST['profissao3'];
$salario = $_POST['salario4'];
$experiencia = $_POST['experiencia5'];

echo "<p>Nome: ".$nome."</p>";
echo "<p>Idade: ".$idade." anos. </p>";
echo "<p>Profissão: ".$profissao."</p>";
echo "<p>Salário pretendido: R$ ".$salario."</p>";
echo "<p>Experiência anterior: ".$experiencia."</p>";
echo "<p>Obrigado, ".$nome.", por realizar seu cadastro para a profissão de ".$profissao."! Agradecemos também por compartilhar sua experiência: ".$experiencia."</p>";
echo "<p><a href='cadastro.html'>↩ Voltar ao Formulário</a></p>";
?>