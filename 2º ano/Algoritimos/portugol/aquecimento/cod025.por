programa {

inteiro seg1, seg2, seg3

  funcao inicio() 
  {
    
    escreva("Qual tamanho do primeiro segmento de reta? ")
    leia(seg1)

    escreva("Qual tamanho do segundo segmento de reta? " )
    leia(seg2)

    escreva("Qual tamanho do terceiro segmento de reta? ")
    leia(seg3)


    se(seg1<seg2+seg3 ou seg2<seg1+seg3 ou seg3<seg1+seg2)
      {
        escreva("Você consegue formar um triângulo com esses segmentos!")
      }

    senao
    {
      escreva("Você não irá conseguir fazer um triângulo com esses segmentos. Sinto muito!")
    }
















  }
}
