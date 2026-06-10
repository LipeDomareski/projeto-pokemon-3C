<?php

class pokemon{
    private string $nome;
    private string $tipo;
    private int $hp;
    private array $ataques;
    private int $defesa;
    private int $velocidade;
    
    public function __construct(string $nome, string $tipo, int $hp, array $ataques, int $defesa, int $velocidade){
        $this->nome = $nome;
        $this->tipo = $tipo;
        $this->hp = $hp;
        $this->ataques = $ataques;
        $this->defesa = $defesa;
        $this->velocidade = $velocidade;
    }


    public function atacar(Pokemon $oponente, int $indiceDoGolpe): string {

    $golpe = $this->ataques[$indiceDoGolpe];

        if ($golpe['tipo'] === 'ataque') {

            $danoFinal = $golpe['dano'];

            $oponente->dano($danoFinal);

            if (isset($golpe['status'])) {

                if ($golpe['status'] === 'queimadura') {
                    $oponente->dano(5);
                    echo "O Pokemon {$jogador2->getNome()} recebeu o status de queimadura!(5 de dano)";
                }

                if ($golpe['status'] === 'envenenado') {
                    echo "O Pokemon {$jogador2->getNome()} recebeu o status de Envenenamento!(10 de dano)";
                    $oponente->dano(10);
                }

                if ($golpe['status'] === 'paralisado') {
                    echo "O Pokemon {$jogador2->getNome()} recebeu o status de Paralisado!(10 de dano)";
                    $oponente->dano(10);
                }
            }

            return "{$this->nome} usou {$golpe['nome']} e causou dano em {$oponente->getNome()}!";
        }

        if ($golpe['tipo'] === 'buff') {
            $atributo = $golpe['atributo'];
            $valor = $golpe['valor'];

            $this->$atributo += $valor;

            return "{$this->nome} usou {$golpe['nome']} e aumentou seu [{$atributo}] em +{$valor}!";
        }

        if ($golpe['tipo'] === 'debuff') {
            $atributo = $golpe['atributo'];
            $valor = $golpe['valor'];

            $oponente->reduzirAtributo($atributo, $valor);

            return "{$this->nome} usou {$golpe['nome']} e diminuiu o [{$atributo}] de {$oponente->getNome()} em -{$valor}!";
        }

        return "{$this->nome} tentou usar um golpe, mas falhou.";
    }

    public function reduzirAtributo(string $atributo, int $valor): void {
        $this->$atributo -= $valor;
        
        if ($this->$atributo < 1) {
            $this->$atributo = 1;
        }
    }



   public function dano(int $dano): void {
        $danoFinal = $dano - $this->defesa;
        
        if ($danoFinal < 0) {
            $danoFinal = 0;
        }

        $this->hp -= $danoFinal;
        
        if ($this->hp < 0) {
            $this->hp = 0;
        }
    }
        
    
    
    
    public function getNome(): string{ return $this->nome; }
    public function getHp(): int{ return $this->hp; }
    public function getTipo():string{ return $this->tipo; }
    public function getAtaques():array{ return $this->ataques; }
    public function getDefesa():int{ return $this->defesa; }
    public function getVelocidade():int{ return $this->velocidade; }
    
}

