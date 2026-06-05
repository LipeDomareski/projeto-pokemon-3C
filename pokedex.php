<?php
require_once 'pokemons.php';

class pokedex {
    public static function pokeObje(): array{
        return [
// ═══════════════════════════════
//  FOGO
// ═══════════════════════════════
new Pokemon(
    "Charmander",
    "fogo",
    80,
    [
        ["nome" => "Arranhao",     "tipo" => "ataque", "dano" => 15],
        ["nome" => "Brasas",       "tipo" => "ataque", "dano" => 20, "status" => "queimadura", "chance" => 0.20],
        ["nome" => "Foco",         "tipo" => "buff",   "atributo" => "ataque", "valor" => 5],
        ["nome" => "Rosnado",      "tipo" => "debuff", "atributo" => "ataque", "valor" => 5],
    ],
    12, 20
),

new Pokemon(
    "Growlithe",
    "fogo",
    90,
    [
        ["nome" => "Mordida",      "tipo" => "ataque", "dano" => 18],
        ["nome" => "Chama Rapida", "tipo" => "ataque", "dano" => 25],
        ["nome" => "Uivo",         "tipo" => "buff",   "atributo" => "ataque", "valor" => 5],
        ["nome" => "Intimidacao",  "tipo" => "debuff", "atributo" => "ataque", "valor" => 5],
    ],
    15, 18
),

new Pokemon(
    "Charmeleon",
    "fogo",
    105,
    [
        ["nome" => "Garra de Metal",   "tipo" => "ataque", "dano" => 20],
        ["nome" => "Lanca Chamas",     "tipo" => "ataque", "dano" => 30, "status" => "queimadura", "chance" => 0.30],
        ["nome" => "Danca do Dragao",  "tipo" => "buff",   "atributo" => "velocidade", "valor" => 5],
        ["nome" => "Rosnado",          "tipo" => "debuff", "atributo" => "ataque", "valor" => 10],
    ],
    18, 25
),

// ═══════════════════════════════
//  ÁGUA
// ═══════════════════════════════

new Pokemon(
    "Squirtle",
    "agua",
    95,
    [
        ["nome" => "Investida",    "tipo" => "ataque", "dano" => 15],
        ["nome" => "Jato dAgua",   "tipo" => "ataque", "dano" => 22],
        ["nome" => "Casco Forte",  "tipo" => "buff",   "atributo" => "defesa", "valor" => 8],
        ["nome" => "Jato de Lama", "tipo" => "debuff", "atributo" => "velocidade", "valor" => 5],
    ],
    20, 12
),

new Pokemon(
    "Psyduck",
    "agua",
    85,
    [
        ["nome" => "Confusao",       "tipo" => "ataque", "dano" => 20],
        ["nome" => "Bolhas",         "tipo" => "ataque", "dano" => 18],
        ["nome" => "Meditacao",      "tipo" => "buff",   "atributo" => "ataque", "valor" => 5],
        ["nome" => "Olhar Estranho", "tipo" => "debuff", "atributo" => "defesa", "valor" => 5],
    ],
    14, 16
),

new Pokemon(
    "Wartortle",
    "agua",
    110,
    [
        ["nome" => "Mordida",     "tipo" => "ataque", "dano" => 20],
        ["nome" => "Hidro Bomba", "tipo" => "ataque", "dano" => 30],
        ["nome" => "Casco Forte", "tipo" => "buff",   "atributo" => "defesa", "valor" => 10],
        ["nome" => "Redemoinho",  "tipo" => "debuff", "atributo" => "velocidade", "valor" => 5],
    ],
    25, 14
),

// ═══════════════════════════════
//  PLANTA
// ═══════════════════════════════

new Pokemon(
    "Bulbasaur",
    "planta",
    90,
    [
        ["nome" => "Chicote de Vinha", "tipo" => "ataque", "dano" => 18],
        ["nome" => "Folha Navalha",    "tipo" => "ataque", "dano" => 22],
        ["nome" => "Crescimento",      "tipo" => "buff",   "atributo" => "ataque", "valor" => 5],
        ["nome" => "Po Ofuscante",     "tipo" => "debuff", "atributo" => "defesa", "valor" => 5],
    ],
    16, 14
),

new Pokemon(
    "Oddish",
    "planta",
    80,
    [
        ["nome" => "Folha",       "tipo" => "ataque", "dano" => 15],
        ["nome" => "Veneno",      "tipo" => "status", "status" => "envenenado", "chance" => 0.40],
        ["nome" => "Crescimento", "tipo" => "buff",   "atributo" => "ataque", "valor" => 5],
        ["nome" => "Absorver",    "tipo" => "cura",   "cura" => 10],
    ],
    14, 10
),

new Pokemon(
    "Ivysaur",
    "planta",
    110,
    [
        ["nome" => "Folha Navalha", "tipo" => "ataque", "dano" => 25],
        ["nome" => "Raio Solar",    "tipo" => "ataque", "dano" => 32],
        ["nome" => "Crescimento",   "tipo" => "buff",   "atributo" => "ataque", "valor" => 8],
        ["nome" => "Po Ofuscante",  "tipo" => "debuff", "atributo" => "defesa", "valor" => 10],
    ],
    20, 16
),

// ═══════════════════════════════
//  ELÉTRICO
// ═══════════════════════════════

new Pokemon(
    "Pikachu",
    "eletrico",
    80,
    [
        ["nome" => "Investida",          "tipo" => "ataque", "dano" => 15],
        ["nome" => "Choque do Trovao",   "tipo" => "ataque", "dano" => 25, "status" => "paralisado", "chance" => 0.25],
        ["nome" => "Agilidade",          "tipo" => "buff",   "atributo" => "velocidade", "valor" => 10],
        ["nome" => "Paralisia",          "tipo" => "status", "status" => "paralisado", "chance" => 0.40],
    ],
    10, 30
),

new Pokemon(
    "Shinx",
    "eletrico",
    85,
    [
        ["nome" => "Mordida",  "tipo" => "ataque", "dano" => 18],
        ["nome" => "Faisca",   "tipo" => "ataque", "dano" => 24],
        ["nome" => "Agilidade","tipo" => "buff",   "atributo" => "velocidade", "valor" => 5],
        ["nome" => "Rugido",   "tipo" => "debuff", "atributo" => "ataque", "valor" => 5],
    ],
    14, 18
),

new Pokemon(
    "Raichu",
    "eletrico",
    100,
    [
        ["nome" => "Cauda de Ferro", "tipo" => "ataque", "dano" => 22],
        ["nome" => "Raio",           "tipo" => "ataque", "dano" => 35, "status" => "paralisado", "chance" => 0.30],
        ["nome" => "Agilidade",      "tipo" => "buff",   "atributo" => "velocidade", "valor" => 10],
        ["nome" => "Paralisia",      "tipo" => "status", "status" => "paralisado", "chance" => 0.50],
    ],
    18, 28
),

// ═══════════════════════════════
//  PEDRA
// ═══════════════════════════════

new Pokemon(
    "Geodude",
    "pedra",
    100,
    [
        ["nome" => "Arremesso de Pedra", "tipo" => "ataque", "dano" => 20],
        ["nome" => "Cabecada",           "tipo" => "ataque", "dano" => 15],
        ["nome" => "Endurecer",          "tipo" => "buff",   "atributo" => "defesa", "valor" => 10],
        ["nome" => "Rugido",             "tipo" => "debuff", "atributo" => "ataque", "valor" => 5],
    ],
    28, 8
),

new Pokemon(
    "Onix",
    "pedra",
    110,
    [
        ["nome" => "Cauda de Ferro",      "tipo" => "ataque", "dano" => 22],
        ["nome" => "Desmoronamento",      "tipo" => "ataque", "dano" => 25],
        ["nome" => "Endurecer",           "tipo" => "buff",   "atributo" => "defesa", "valor" => 10],
        ["nome" => "Olhar Intimidador",   "tipo" => "debuff", "atributo" => "ataque", "valor" => 5],
    ],
    35, 12
),

new Pokemon(
    "Graveler",
    "pedra",
    120,
    [
        ["nome" => "Arremesso de Pedra", "tipo" => "ataque", "dano" => 22],
        ["nome" => "Avalanche",          "tipo" => "ataque", "dano" => 30],
        ["nome" => "Endurecer",          "tipo" => "buff",   "atributo" => "defesa", "valor" => 12],
        ["nome" => "Rugido",             "tipo" => "debuff", "atributo" => "ataque", "valor" => 10],
    ],
    32, 7
),

// ═══════════════════════════════
//  DARK
// ═══════════════════════════════

new Pokemon(
    "Houndour",
    "dark",
    85,
    [
        ["nome" => "Mordida",       "tipo" => "ataque", "dano" => 20],
        ["nome" => "Chamas Negras", "tipo" => "ataque", "dano" => 28, "status" => "queimadura", "chance" => 0.25],
        ["nome" => "Uivo",          "tipo" => "buff",   "atributo" => "ataque", "valor" => 5],
        ["nome" => "Intimidacao",   "tipo" => "debuff", "atributo" => "ataque", "valor" => 5],
    ],
    14, 22
),

new Pokemon(
    "Zorua",
    "dark",
    80,
    [
        ["nome" => "Arranhao",       "tipo" => "ataque", "dano" => 18],
        ["nome" => "Ataque Sombrio", "tipo" => "ataque", "dano" => 25],
        ["nome" => "Ilusao",         "tipo" => "buff",   "atributo" => "velocidade", "valor" => 10],
        ["nome" => "Olhar Maligno",  "tipo" => "debuff", "atributo" => "defesa", "valor" => 5],
    ],
    12, 26
),

new Pokemon(
    "Umbreon",
    "dark",
    130,
    [
        ["nome" => "Mordida",         "tipo" => "ataque", "dano" => 20],
        ["nome" => "Pulso Sombrio",   "tipo" => "ataque", "dano" => 28],
        ["nome" => "Luz da Lua",      "tipo" => "cura",   "cura" => 25],
        ["nome" => "Barreira Sombria","tipo" => "buff",   "atributo" => "defesa", "valor" => 10],
    ],
    30, 15
),

// ═══════════════════════════════
//  FANTASMA
// ═══════════════════════════════

new Pokemon(
    "Gastly",
    "fantasma",
    70,
    [
        ["nome" => "Lambida",      "tipo" => "ataque", "dano" => 18],
        ["nome" => "Bola Sombria", "tipo" => "ataque", "dano" => 28],
        ["nome" => "Hipnose",      "tipo" => "status", "status" => "dormindo",     "chance" => 0.35],
        ["nome" => "Maldicao",     "tipo" => "status", "status" => "amaldicoado",  "chance" => 1.00],
    ],
    10, 28
),

new Pokemon(
    "Haunter",
    "fantasma",
    90,
    [
        ["nome" => "Bola Sombria",    "tipo" => "ataque", "dano" => 30],
        ["nome" => "Pesadelo",        "tipo" => "ataque", "dano" => 25],
        ["nome" => "Hipnose",         "tipo" => "status", "status" => "dormindo", "chance" => 0.40],
        ["nome" => "Olhar Assustador","tipo" => "debuff", "atributo" => "defesa", "valor" => 5],
    ],
    15, 30
),

new Pokemon(
    "Duskull",
    "fantasma",
    100,
    [
        ["nome" => "Sombra Noturna", "tipo" => "ataque", "dano" => 20],
        ["nome" => "Assombracao",    "tipo" => "ataque", "dano" => 25],
        ["nome" => "Nevoa",          "tipo" => "buff",   "atributo" => "defesa", "valor" => 8],
        ["nome" => "Hipnose",        "tipo" => "status", "status" => "dormindo", "chance" => 0.30],
    ],
    25, 10
),

// ═══════════════════════════════
//  VENENO
// ═══════════════════════════════

new Pokemon(
    "Ekans",
    "veneno",
    80,
    [
        ["nome" => "Picada Venenosa", "tipo" => "ataque", "dano" => 18],
        ["nome" => "Mordida",         "tipo" => "ataque", "dano" => 15],
        ["nome" => "Veneno",          "tipo" => "status", "status" => "envenenado", "chance" => 0.40],
        ["nome" => "Enrolar",         "tipo" => "buff",   "atributo" => "defesa", "valor" => 5],
    ],
    12, 18
),

new Pokemon(
    "Arbok",
    "veneno",
    105,
    [
        ["nome" => "Presas Toxicas", "tipo" => "ataque", "dano" => 28],
        ["nome" => "Mordida",        "tipo" => "ataque", "dano" => 20],
        ["nome" => "Veneno",         "tipo" => "status", "status" => "envenenado", "chance" => 0.50],
        ["nome" => "Intimidacao",    "tipo" => "debuff", "atributo" => "ataque", "valor" => 5],
    ],
    18, 20
),

new Pokemon(
    "Croagunk",
    "veneno",
    95,
    [
        ["nome" => "Golpe Venenoso", "tipo" => "ataque", "dano" => 22],
        ["nome" => "Soco Baixo",     "tipo" => "ataque", "dano" => 25],
        ["nome" => "Veneno",         "tipo" => "status", "status" => "envenenado", "chance" => 0.40],
        ["nome" => "Provocacao",     "tipo" => "debuff", "atributo" => "defesa", "valor" => 5],
    ],
    16, 17
),
        
];

    }
}

// $pokeList = [$char, $vulp, $grow, $squir, $psy, $poli, $bulba, $odd, $bells];

// Nome	        Tipo	HP	Ataque	Defesa
// Charmander	Fogo	80	18	    12
// Vulpix	    Fogo	75	20	    10
// Growlithe	Fogo	90	17	    13
// Squirtle	    Água	90	15	    18
// Psyduck	    Água	85	16	    14
// Poliwag	    Água	80	17	    13
// Bulbasaur	Planta	85	16	    16
// Oddish	    Planta	75	18	    12
// Bellsprout	Planta	80	19	    11