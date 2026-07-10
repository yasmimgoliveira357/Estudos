programa {

inteiro pnum, unum, inum, contador

  funcao inicio() 
  {

    escreva("Digite o primeiro valor: ")
    leia(pnum)

    escreva("Digite o último valor: ")
    leia(unum)

    escreva("Digite o incremento: ")
    leia(inum)

    contador = pnum

    enquanto(contador <= unum)
      {
        escreva(contador, " ")
        contador = contador + inum
      }






  }
}
