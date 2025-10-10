programa {

inteiro ano

  funcao inicio() 

  {
    
    escreva("Qual Ano você nasceu? ")
    leia(ano)

    se(ano%400==0)
    escreva("Você nasceu em um ano BISSEXTO.")

    senao se((ano % 4 == 0) e (ano % 100 != 0))
    escreva("Você nasceu em um ano BISSEXTO, que legal!")

    senao
    escreva("Você não nasceu em um ano BISSEXTO.")

  }
}
