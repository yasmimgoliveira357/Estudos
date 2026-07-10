programa {

inteiro num, contador = 1

  funcao inicio() 
  {
    
    escreva("Digite um número inteiro: ")
    leia(num)

    enquanto(contador <= num)
      {
        escreva(contador, " ")
        contador = contador + 1
      }

    escreva("Acabou!")

  }
}
