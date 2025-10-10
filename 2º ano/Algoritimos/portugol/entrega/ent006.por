programa {

//Yasmim Gomes

const inteiro xp_base = 5000
const real gp_base = 1000.0

cadeia nome_per
inteiro level_per
real bonus, xp_final, gp_final

  funcao inicio() 
  {
    
    escreva("--- Calculadora de Recompensas de Quest ---\n")
    escreva("Nome do Personagem:")
    leia(nome_per)
    escreva("Level do Personagem:")
    leia(level_per)

    se (level_per <= 30)
      {
        bonus = 1.0
        
      }
    senao se (level_per <= 60)
      {
        bonus = 1.2
        

      }
    senao
      {
        bonus = 1.5
        

      }


      xp_final= xp_base * bonus
      gp_final= gp_base * bonus

    escreva("--- Recompensa Final para ",nome_per," ---\n")
    escreva("Bônus de Level aplicado:" , bonus, "\n")
    escreva("Rescompensa Final de XP:" , xp_final, "\n")
    escreva("Recompensa Final de GP:" , gp_final, "\n")












  }
}
