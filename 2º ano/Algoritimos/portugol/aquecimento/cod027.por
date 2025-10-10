programa {

real nota1, nota2, vl_media

  funcao inicio() 
  {
    
    escreva("Quanto você tirou na primeira prova? ")
    leia(nota1)

    escreva("E na segunda, qual foi sua nota? ")
    leia(nota2)

    vl_media= nota1 + nota2 /2

    escreva("O valor da sua Média nas duas provas é ", vl_media, ".\n")

    se(vl_media<=4.9)
    {
      escreva("Você foi REPROVADO!\n")
    }

    senao se(vl_media<+6.9)
    {
      escreva("Você está de RECUPERAÇÃO!\n")
    }

    senao
    {
      escreva("Você foi APROVADO! Parabéns.\n")
    }






















  }
}
