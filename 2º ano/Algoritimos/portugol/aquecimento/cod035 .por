programa {

cadeia luxo, carro, popular
inteiro dia_alug, km
real vl_total

  funcao inicio() 
  {

    escreva("Qual tipo de carro você escolheu? ")
    leia(carro)

    escreva("Quantos dias de alugados? ")
    leia(dia_alug)

    escreva("Quantos Km foram percorridos? ")
    leia(km)

    //Carro Popular

    se(carro==popular e km<=100)
    {
      vl_total=(km*0.20)+(90*dia_alug)
      escreva("Você pagará R$0.20 por km rodado. O valor total do aluguel é R$", vl_total,".")
    }

    senao se(km>100)
    {
      vl_total=(km*0.10)+(90*dia_alug)
      escreva("O valor do aluguel será R$", vl_total,".\n")
    }

    //Carro de Luxo

    se(carro==luxo e km<=200)
    {
      vl_total=(km*0.30)+(150*dia_alug)
      escreva("O valor do aluguel será R$", vl_total, ".")
    }

    senao se(carro==luxo e km>200)
    {
      vl_total=(km*0.25)+(150*dia_alug)
      escreva("O valor do aluguel será R$", vl_total,".")
    }


  }
}
