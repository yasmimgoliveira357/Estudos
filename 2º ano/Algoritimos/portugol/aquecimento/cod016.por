programa {

inteiro quant_c, anos, total_c, total_m, dia_total


  funcao inicio() 
  {
    
    escreva("Quantos cigarros você fuma por dia? ")
    leia(quant_c)

    escreva("Você fuma há quantos anos? ")
    leia(anos)


    total_c=quant_c*365
    total_m=total_c*10
    dia_total=total_m/(60*24)

    escreva("Você perde ", total_m, " minutos de vida, que equivale a ", dia_total, " dias da sua vida!\n")
















  }
}
