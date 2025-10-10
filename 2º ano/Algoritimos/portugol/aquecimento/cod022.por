programa {

inteiro ano, idade, anosf, anosp

  funcao inicio()

  {
    
  escreva("Qual seu ano de nascimento? ")
  leia(ano)

  idade=2025-ano

  se (idade<18)
  { 
    anosf=idade-18
    escreva("Você não pode se alistar, faltam ", anosf, " ano(s) para poder se alistar.")
  }

  senao se (idade>18)
    {
      anosp=idade-18
      escreva("Se passaram ", anosp, " anos que você não se alistou. Vá se alistar!")
    }

  senao 
    {
      escreva("Você pode se alistar no exercíto!" )
    }

  }
}
