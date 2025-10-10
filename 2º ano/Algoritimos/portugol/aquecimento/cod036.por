programa {

inteiro pontos
real horas, fatura

  funcao inicio() 
  {
    
    escreva("Quantas horas de atividades físicas você fez esse mês? ")
    leia(horas)

    //Transformando Horas em Pontos

      se(horas<=10)
      {
        pontos=horas*2
        escreva("Você ganhou ", pontos, " pontos. \n")
      }


      senao se(horas>10<=20)
      {
        pontos=horas*5
        escreva("Você ganhou ", pontos, " pontos. \n")
      }

      senao
      {
        pontos=horas*10
        escreva("Você ganhou ", pontos, " pontos. \n")
      }


    //Calculando a fatura

      fatura=pontos*0.05

      escreva("O total do seu dinheiro correspondente aos seus pontos cocebidos é R$", fatura, ". \n" )













  }
}
