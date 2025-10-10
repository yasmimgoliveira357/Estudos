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
        escreva("Você consegue formar um triângulo com esses segmentos!\n")
      }

    senao
    {
      escreva("Você não irá conseguir fazer um triângulo com esses segmentos. Sinto muito!\n")
    }


    //Tipo de Triângulo

    se(seg1==seg2==seg3  )
    {
      escreva("Esse triânculo é um equilatero, já que todos os seus lados são iguais.\n")
    }

    senao se(seg1==seg2 ou seg2==seg3 ou seg3==seg1)
    {
      escreva("Esse triângulo é um isoceles, já que so tem dois lados iguais.\n")
    }

    senao
    {
      escreva("Esse triângulo é um escaleno, ja que não possui nenhum lado igual.\n")
    }

















  }
}
