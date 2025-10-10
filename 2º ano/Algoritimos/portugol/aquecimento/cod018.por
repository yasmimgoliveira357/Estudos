programa {

real idade, ano

  funcao inicio()

  {

  escreva("Qual seu ano de nascimento? ")
  leia(ano)

  idade=2025-ano

  escreva("Sua idade é ", idade, " anos.")

  se(idade<=15)
  escreva("Você não tem idade para votar!")
    
  senao(idade>=16)
  escreva("\n Você pode votar!")



  }
}
