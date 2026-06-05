<?php

require_once 'pokemons.php';

class jogador extends pokemon{

    public function jogarTurno(pokemon $playerHumano): void{
        $escolha = rand(1,3);

        if($escolha == 1){
            $this->atacar($playerHumano);
        }elseif($escolha == 2) {
            $this->defesa = 10;
            echo "{$this->nome} se preparou para defender!";
        }else{
            $this->atacar += 5;
            echo "{$this->nome} aumentou o próprio ataque!";
        }
    }

}