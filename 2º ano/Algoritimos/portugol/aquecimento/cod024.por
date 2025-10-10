programa {

inteiro km, vl_total

  funcao inicio() 

  {
    
    escreva("Olá, quantos KM você deseja percorrer? ")
    leia(km)

    se (km<=200)
      {
        vl_total= km * 0.50
        escreva("O preço da sua passagem será de R$ ", vl_total, ". Tenha uma ótima viagem!")
      }

    senao
      {
        vl_total=km * 0.45
        escreva("O valor da sua passagem será de ", vl_total, ". Boa Viagem!")
      }


















  }
}
