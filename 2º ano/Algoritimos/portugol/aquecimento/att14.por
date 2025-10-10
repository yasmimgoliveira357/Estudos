programa {

real km, dia, pctotal, valorkm, valordia

  funcao inicio() 
  {
    
    escreva("Quantos Km o carro percorreu? ")
    leia(km)
    escreva("Quantos dias o carro foi alugado? ")
    leia(dia)

    valorkm=km*0.20
    valordia=dia*90
    pctotal=valorkm+valordia

    escreva("O valor total do aluguel desse carro é de ", pctotal, "R$")


  }
}
