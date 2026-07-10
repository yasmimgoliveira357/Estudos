programa {

inteiro pnum, unum, inum, corretor, contador

  funcao inicio() 
  {

    escreva("Digite o primeiro valor: ")
    leia(pnum)

    escreva("Digite o último valor: ")
    leia(unum)

    escreva("Digite o incremento: ")
    leia(inum)

    se(pnum > unum )
    {
      escreva("Você é Burro! Vou corrigir pra você, o primeiro número tem que ser menor que o último. \n")
      corretor=pnum
      pnum=unum
      unum=corretor
    }

   
    contador = pnum

    enquanto(contador <= unum)
      {
        escreva(contador, " ")
        contador = contador + inum
      }
      
  }
}
