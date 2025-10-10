programa {

real alt, base, vl_area

  funcao inicio() 
  {
    
    escreva("Qual o comprimento do seu terreno? ")
    leia(base)

    escreva("Qual a largura de terreno? ")
    leia(alt)

    vl_area= alt * base

    se(vl_area<100)
    {
      escreva("TERRENO POPULAR!")
    }

    senao se(vl_area<=500)
    {
      escreva("TERRENO MASTER!")
    }

    senao
    {
      escreva("TERRENO VIP!")
    }









  }
}
