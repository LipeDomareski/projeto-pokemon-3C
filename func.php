<?php
require_once 'pokedex.php';

//func de carregamento de turnos!
function carregarTurno(){

 for ($ciclo = 0; $ciclo < 3; $ciclo++) {
        for ($ponto = 0; $ponto < 3; $ponto++) {
        $tempoSorteado = rand(200000, 700000); 
        usleep($tempoSorteado);
            echo ".";
            flush();
        }
        
        usleep(rand(300000, 500000));
        
        echo "\r\x1b[2K"; 
        flush();
        system('clear');
    }
}

//func de listar objetos!
function escolherPokemon(array $lista, string $nomePlayer): pokemon {
    echo "=====================================\n";
    echo "👤 {$nomePlayer}: Escolha seu Pokémon:\n";
    echo "=====================================\n";

    carregarTurno();

    foreach ($lista as $id => $poke){
        echo"================================================\n\n";
        echo "[{$id}] - {$poke->getNome()} | Tipo: {$poke->getTipo()} | HP: {$poke->getHp()} | DEFESA: {$poke->getDefesa()} | VELOCIDADE: {$poke->getVelocidade()}\n\n" ;
        echo "ATAQUES:\n";
        foreach ($poke->getAtaques() as $index => $ataque){
            echo "Nome:" . $ataque['nome'] . " Tipo: " . $ataque['tipo'];

            if ($ataque['tipo'] === 'ataque') {
            echo " (Dano: " . $ataque['dano'] . ")";
            }

            if ($ataque['tipo'] === 'buff' || $ataque['tipo'] === 'debuff') {
                echo " (Afeta: " . $ataque['atributo'] . " em " . $ataque['valor'] . ")";
            }
            if ($ataque['tipo'] === 'status') {
            echo " (Status: " . $ataque['status'] . " Chance de: " . $ataque['chance'] .")";
            }

            echo "\n";
        }
        
    }

    echo"================================================\n";
    $escolha = (int)readline("Digite o número do Pokémon escolhido: ");
    system('clear');
    
    return $lista[$escolha];

}



