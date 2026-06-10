<?php
require_once 'pokemons.php';
require_once 'func.php';
require_once 'pokedex.php';


$pokedisponiveis = pokedex::pokeObje();

$jogador1 = escolherPokemon($pokedisponiveis, "JOGADOR1");
echo "👉 Escolhido: " . $jogador1->getNome() . " !\n\n";

$jogador2 = escolherPokemon($pokedisponiveis, "JOGADOR2");
echo "👉 Escolhido: "  . $jogador2->getNome() . " !\n\n";

echo "BATALHA INICIADA: jogador1 VS jogador2 \n\n";

$historicoBatalha = [];
$turno = 1;

echo "⚔️ A BATALHA COMEÇOU! ⚔️\n\n";

if ($jogador1->getVelocidade() >= $jogador2->getVelocidade()) {
    $atacante = $jogador1;
    $defensor = $jogador2;
} else {
    $atacante = $jogador2;
    $defensor = $jogador1;
}

while ($jogador1->getHp() > 0 && $jogador2->getHp() > 0) {
    echo "\n--- TURNO DE " . strtoupper($atacante->getNome()) . " ---\n";
    echo "{$atacante->getNome()} (HP: {$atacante->getHp()}) vs {$defensor->getNome()} (HP: {$defensor->getHp()})\n";

    echo "Escolha seu movimento:\n";
    foreach ($atacante->getAtaques() as $index => $ataque) {
        echo "[$index] {$ataque['nome']}\n";
    }

    $escolha = (int) readline("Digite o número do ataque: ");

    $resultado = $atacante->atacar($defensor, $escolha);
    echo "\n" . $resultado . "\n";
    echo "Dano aplicado! HP de {$defensor->getNome()} agora é: {$defensor->getHp()}\n";

    if ($defensor->getHp() <= 0) {
        echo "\n🏆 " . $atacante->getNome() . " VENCEU A BATALHA!\n";
        break;
    }

    $temp = $atacante;
    $atacante = $defensor;
    $defensor = $temp;

    readline("\nPressione ENTER para o próximo turno...");
}

echo "\n====================================\n";
echo "📜 LOG COMPLETO DA BATALHA 📜\n";
echo "====================================\n";

foreach ($historicoBatalha as $Log) {
    echo $Log . "\n";
}

echo "====================================\n";
