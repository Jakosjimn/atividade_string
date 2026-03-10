<?php

$nome = $_POST["nome"];
$email = $_POST["email"];
$frase = $_POST["frase"];

echo "<h2>Resultados</h2>";

// 1. Nome formatado
$nomeMinusculo = strtolower($nome);
$nomeFormatado = ucfirst($nomeMinusculo);
echo "Nome formatado: " . $nomeFormatado . "<br>";

// 2. Quantidade de caracteres
$totalCaracteres = strlen($nome);
echo "Total de caracteres: " . $totalCaracteres . "<br>";

// 3. Primeiro nome
$partesNome = explode(" ", $nome);
$primeiroNome = $partesNome[0];
echo "Primeiro nome: " . $primeiroNome . "<br>";

// 4. Verificar email
if (strpos($email, "@") !== false) {
    echo "Email válido!<br>";
} else {
    echo "Email inválido<br>";
}

// 5. Censura automática
$fraseModificada = str_replace("programação", "tecnologia", $frase);
echo "Frase modificada: " . $fraseModificada . "<br>";

// 6. Frase invertida
$fraseInvertida = strrev($frase);
echo "Frase invertida: " . $fraseInvertida . "<br>";

// 7. Comparação com admin
if (strtolower($primeiroNome) == "admin") {
    echo "Usuário administrador detectado!";
} else {
    echo "Usuário comum";
}

?>