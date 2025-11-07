<?php



$pontos = 0;

print("Seja bem vindo ao musicalidômetro. Preciso apenas que você responda algumas questões \ne aí vamos dizer que tipo de apreciador de música você é!\n");

$nome = readline("Qual é o seu nome?: ");
$idade = readline("Qual é sua idade?: ") . "\n";



print ("Qual desses gêneros abaixo você mais gosta?: \n");
print "
[ 1 ] Funk
[ 2 ] Samba
[ 3 ] Pagode
[ 4 ] Rock ";
$escolha = readline(": ") . "\n";

if ($escolha == 1) {
    $pontos -= 50;
} else if ($escolha == 2) {
    $pontos += 20;
} else if ($escolha == 3) {
    $pontos += 25;
} else {
    $pontos += 50;
}

print("Qual dessas músicas você sem dúvidas ouviria numa viagem de ônibus?: \n");
print "
[ 1 ] Música do CSS
[ 2 ] MONTAGEM XONADA
[ 3 ] Smells like teen spirit ";
$escolha = readline(": ") . "\n";

if ($escolha == 1) {
    $pontos += 50;
} else if ($escolha == 2) {
    $pontos += 05;
} else if ($escolha == 3) {
    $pontos += 25;
}

print("Quando você quer estudar ou trabalhar, o que você costuma ouvir? \n");
print "
[ 1 ] LoFi
[ 2 ] Phonk
[ 3 ] Metal
[ 4 ] Pagodinho ";
$escolha = readline(": ") . "\n"; 

if ($escolha == 1) {
    $pontos += 20;
} else if ($escolha == 2) {
    $pontos -= 10;
} else if ($escolha == 3) {
    $pontos += 35;
} else {
    $pontos += 50;
}

print("Qual dessas músicas mais te marcou de maneira ÉPICA? \n");
print "
[ 1 ] Sorriso resplandecente (Dragon ball GT)
[ 2 ] Mas que nada (Jorge Ben Jor)
[ 3 ] Sweet Child O'mine (Guns and Roses)
[ 4 ] Die with a smile (Bruno Mars)
[ 5 ] Casca de bala (Thullio Milionário)
[ 6 ] Dynamite (BTS)
[ 7 ] Shake it off (Taylor Swfit)";
$escolha = readline(": ") . "\n";

if ($escolha == 1) {
    $pontos += 100;
} else if ($escolha == 2) {
    $pontos -= 35;
} else if ($escolha == 3) {
    $pontos += 50;
} else if ($escolha == 4) {
    $pontos += 30;
} else if ($escolha == 5) {
    $pontos += 0;
} else if ($escolha == 6) {
    $pontos += 5;
} else {
    $pontos -= 10;
}

print("Pronto! Agora vamos calcular o seu nível de ouvinte músical");
print(".");
usleep(500000);
print(".");
usleep(500000);
print(".");
usleep(500000);
print("\n");

if($pontos >= 170){
    print("Parabéns $nome, seu nível músical é BADBOY TOTAL. Você tem o gosto de um verdadeiro badboy \u{1F60E}");
} else if($pontos < 170 and $pontos >= 100 ){
    print("$nome, o seu nível músical é de um APRECIADOR MUSICAL. Você gosta muito de músicas que são VERDADEIRAMENTE boas. Parabéns!");
} else if ($pontos < 100 and $pontos >= 35){
    print("Poxa, $nome, seu gosto é meio genérico, que tal ouvir outros tipos de músicas?? Seu nível é MARGARINA SEM SAL");
} else if ($pontos < 35 and $pontos >= 1){
    print("Você tem um gosto peculiar, $nome, eu é que não me arrisco julgar ele. Mas o seu nível músical é decididamente EPILÉTICO");
} else {
print("Infelizmente você é um caso perdido $nome, seu nível músical é FEZES TOTAL. Que tal começar a ouvir música boa?");
}
