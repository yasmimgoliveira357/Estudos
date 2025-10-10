programa {

real salario, nv_salario
cadeia genero, feminino, masculino
inteiro anos

  funcao inicio() 
  {
    
    escreva("Qual seu salário atual? ")
    leia(salario)

    escreva("Seu Gênero? ")
    leia(genero)

    escreva("Há quantos anos você atua nesta empresa? ")
    leia(anos)

  //Mulheres
  
    se(genero==feminino)
    { 
      se(anos<=15)
      {
        nv_salario=(salario*1.05)
        escreva("Seu salário atual será R$", nv_salario, ". Parabéns!\n")
      }

      senao se(genero==feminino e  anos>15e anos<=20)
      {
        nv_salario=(salario*1.12)
        escreva("Seu salário atual será R$", nv_salario, ". Parabéns!\n")
      }

      senao
      {
        nv_salario=(salario*1.23)
        escreva("Seu salário atual será R$", nv_salario, ". Parabéns!\n")
      }

    }
  //Homens
    senao se(genero==masculino)
  {
    se(anos<=20)
    {
      nv_salario=(salario*1.03)
      escreva("Seu salário atual será R$", nv_salario, ". Parabéns!\n")
    }

    senao se(anos>20 e anos<=30)
    {
      nv_salario=(salario*1.13)
      escreva("Seu salário atual será R$", nv_salario, ". Parabéns!\n")
    }

    senao
    {
       nv_salario=(salario*1.25)
      escreva("Seu salário atual será R$", nv_salario, ". Parabéns!\n")
    }
  }


  }
}
