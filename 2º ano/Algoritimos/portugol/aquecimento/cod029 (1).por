programa {

inteiro salario, anos, novo_sal
cadeia nome

  funcao inicio() 
  {
    
    escreva("Qual seu nome? ")
    leia(nome)

    escreva("Quantos anos você trabalha nessa empresa? ")
    leia(anos)

    escreva("Qual valor do seu salário atual? ")
    leia(salario)


    se(anos<=3)
    {
      novo_sal= salario + (salario*3/100)
      escreva("Você receberá um aumento de 3%. Seu salário será: ", novo_sal,".\n")
    }
    
    senao se(anos>3 e anos<10)
    {
      novo_sal= salario + (salario*12.5/100)
      escreva("Você receberá um aumento de 12.5%. Seu salário será: ", novo_sal,".\n")
    }

    senao
    {
      novo_sal= salario + (salario*20/100)
      escreva("Você receberá um aumento de 20%. Seu salário será: ", novo_sal,".\n")
    }






  }
}
