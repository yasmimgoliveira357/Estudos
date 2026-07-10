alert("Bem-Vindo a o jogo do número secreto!")

let numeroSecreto = parseInt(Math.random()*10); 
let chute;
let tentativas = 1; //tentativas++

//Enquanto o chute "não for igual"(DIFERENTE) a o número secreto
while(chute != numeroSecreto)
{
    chute = prompt("Escolha um número entre 1 e 10:");
    
    if(chute == numeroSecreto) //se
    {
        break;
    }
    else //senão
    {
        tentativas++;
        if(chute > numeroSecreto) //se
        {
            alert(`O número secreto é menor ${chute}`);
        }
        else //senão
        {
            alert(`O número secreto é maior ${chute}`);
        }
    }
}

//Operador ternário
let PalavraTentativa = tentativas > 1 ? "Tentativa" : "Tentativas";


alert(`Parabéns, você descobriu meu número secreto ${numeroSecreto}, com ${tentativas} ${PalavraTentativa}!`); //Template String

console.log (numeroSecreto);






