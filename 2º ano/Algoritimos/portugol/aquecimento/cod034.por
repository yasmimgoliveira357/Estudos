programa {

inteiro peso, imc
real altura 

  funcao inicio() 
  {
    
    escreva("Qual sua altura? ")
    leia(altura)

    escreva("Qual seu peso? ")
    leia(peso)


    imc=peso / (altura*altura)


    se(imc < 18.5)
    {
      escreva("Seu IMC está abaixo do peso! \n")
    }

    senao se(imc >18.5 <=25)
    {
      escreva("Seu IMC está no Peso Ideal! \n")
    }

    senao se(imc > 25 <30)
    {
      escreva("Seu IMC está com Sobrepeso! \n")
    }

    senao se(imc > 30 < 40)
    {
      escreva("Seu IMC está com Obesidade! \n")
    }

    senao
    {
      escreva("Seu IMC está com Obesidade Mórbida! \n")
    }


  }
}
