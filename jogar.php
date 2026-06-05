<?php
require_once 'pokemons.php';
require_once 'func.php';
require_once 'pokedex.php';
// require_once 'bot.php';


$pokedisponiveis = pokedex::pokeObje();

$jogador1 = escolherPokemon($pokedisponiveis, "JOGADOR1");
echo "👉 Escolhido: " . $jogador1->getNome() . " !\n\n";



$jogador2 = escolherPokemon($pokedisponiveis, "JOGADOR2");
echo "👉 Escolhido: "  . $jogador2->getNome() . " !\n\n";

echo "BATALHA INICIADA: jogador1 VS jogador2 \n\n";

$historicoBatalha = [];
$turno = 1;

echo "⚔️ A BATALHA COMEÇOU! ⚔️\n\n";

while ($jogador1->getHp() > 0 && $jogador2->getHp() > 0) {
    
    if ($jogador1->getVelocidade() >= $jogador2->getVelocidade()) {
        $atacante = $jogador1;
        $defensor = $jogador2;
        echo $jogador1->getNome() . " é mais rápido e começa atacando!\n";
    }
    elseif ($jogador1->getVelocidade() <= $jogador2->getVelocidade()) {
    $atacante = $jogador2;
    $defensor = $jogador1;
    echo $jogador2->getNome() . " é mais rápido e começa atacando!\n";
    }

    echo "----------------------------------------\n";
    echo "⚡ TURNO DO PLAYER {$turno} (" . $atacante->getNome() . ") ⚡\n";
    echo "Sua Vida: " . $atacante->getHp() . " HP | Inimigo: " . $defensor->getHp() . " HP\n\n";

    echo "Escolha o seu movimento:\n";
    foreach ($atacante->getAtaques() as $index => $ataque) {
        echo "[$index] " . $ataque['nome'] . " (" . $ataque['tipo'] . ")\n";
    }

    $escolha = (int) readline("Digite o número do ataque: ");

    $atacante->atacar($defensor, $escolha);

    if ($defensor->getHp() <= 0) {
        echo "\n💀 " . $defensor->getNome() . " desmaiou!\n";
        echo "🏆 PLAYER {$turno} VENCEU A BATALHA!\n";
        break;
    }

$mensagemDoTurno = $atacante->atacar($defensor, $escolha);

echo $mensagemDoTurno . "\n";

$historicoBatalha[] = "Turno {$turno}: " . $mensagemDoTurno;

    $turno = ($turno === 1) ? 2 : 1;
    
    echo "\nPressione ENTER para passar o turno...";
    readline();
    echo "\n\n";
}

echo "\n====================================\n";
echo "📜 LOG COMPLETO DA BATALHA 📜\n";
echo "====================================\n";

foreach ($historicoBatalha as $linhaLog) {
    echo $linhaLog . "\n";
}

echo "====================================\n";
