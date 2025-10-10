programa {

real m, divisao1, divisao2, divisao3, multiplicacao1, multiplicacao2, multiplicacao3

  funcao inicio() 
  {

    escreva("Digite uma distância em metros: ")
    leia(m)

    divisao1=m/0.001
    divisao2=m/0.01
    divisao3=m/0.1

    escreva( divisao1,"Km \n")
    escreva(divisao1,"Km \n")
    escreva( divisao2, "Hm \n")
    escreva( divisao3,"Dam \n")

    multiplicacao1=m*10
    multiplicacao2=m*100
    multiplicacao3=m*1000

    escreva( multiplicacao1,"dm \n")
    escreva( multiplicacao2,"cm \n")
    escreva( multiplicacao3,"mm \n")



  }
}
