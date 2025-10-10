programa {

inteiro casa, salario, anos_pagar 
real vp_total, meses_t, salario_t

  funcao inicio() 
  {

    escreva("Para fazermos seu empréstimo, precisamos saber o valor da casa? ")
    leia(casa)

    escreva("Para concluirmos o empréstimo, qual valor do seu salário? ")  
    leia(salario)

    escreva("e por fim, em quantos anos você deseja pagar essa casa? ")
    leia(anos_pagar)


    meses_t= anos_pagar * 12
    vp_total= casa / meses_t
    salario_t= salario * 0.30

    se(vp_total <= 0.30*salario)
    {
      escreva("Seu empréstimo foi aprovado. Parabéns!")
    }

    senao
    {
      escreva("O seu empréstimo foi negado. Sinto muito!")
    }

  }
}
