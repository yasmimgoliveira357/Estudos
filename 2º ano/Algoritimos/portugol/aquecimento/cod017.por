programa {

inteiro velocidade, velocidadef


  funcao inicio() 

  {
    
  escreva("Qual a velocidade do carro? ")
  leia(velocidade)

  se (velocidade<=80)

  escreva("Você está dentro do limite. Parabéns!")

  senao se(velocidade>80)
  velocidadef=(velocidade-80)*5

  escreva("Você está fora do limite permitido, sua multa será de R$", velocidadef, ".")





  }
}
