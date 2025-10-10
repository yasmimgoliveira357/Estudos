programa {

inteiro valorc 
real pc_desconto
cadeia  nome, sexo

  funcao inicio() 

  {

    escreva("Seja muito Bem-vindo querido cliente. Qual seu nome? ")
    leia(nome)

    escreva("Qual seu Gênero para darmos um ótimo desconto? ")
    leia(sexo)

    escreva("Qual valor das suas compras a o todo? ")
    leia(valorc)

    se (sexo=="Feminino")
      {
        pc_desconto=valorc * 0.87
        escreva("O valor da sua compra será R$ ", pc_desconto, " com desconto nosso desconto especial. Feliz Dia das Mulheres!")
      }

    senao 
      {
        pc_desconto=valorc * 0.95
        escreva("O valor da sua compra será de R$ ", pc_desconto, " com o nosso desconto, pois você é um cliente especial também!")
      }
      

  }
}
