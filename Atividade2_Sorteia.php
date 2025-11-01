<?php

$NumeroSorteado = rand(1, 100);
$Chute = 0;
$NumeroTentativas = 10;

print("Um número de 1 a 100 foi sorteado\nVocê tem 10 tentativas para acertá-lo ");


while ($Chute != $NumeroSorteado && $NumeroTentativas > 1) {
    $Chute = (int) readline("Me diga o seu chute: ");

    if ($Chute > $NumeroSorteado) {
        $NumeroTentativas--;
        print("O número sorteado é mais baixo que isso.Você tem mais $NumeroTentativas tentativas.\n");
    } else if ($Chute < $NumeroSorteado) {
        $NumeroTentativas--;
        print("O número sorteado é mais alto que isso.Você tem mais $NumeroTentativas tentativas.\n");
    } else {
        print("Você acertou o Número sorteado.");
    }
}


if ($NumeroTentativas == 10) {
    print("Você fez 100 pontos!!! Quanta sorte!");
} else if ($NumeroTentativas < 10 && $NumeroTentativas >= 8) {
    print("Você fez 80 pontos!!! Muito bom!");
} else if ($NumeroTentativas < 8 && $NumeroTentativas >= 5) {
    print("Você fez 45 pontos!!! Até que foi bem!");
} else if ($NumeroTentativas < 5 && $NumeroTentativas > 1) {
    print("Você fez 20 pontos!!! Foi por pouco!");
} else if ($NumeroTentativas <= 1) {
    print("Você perdeu!");
}
