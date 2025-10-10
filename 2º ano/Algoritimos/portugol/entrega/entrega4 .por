programa {

  const inteiro magic_level_requerido_magia = 15, skill_minima_arma = 70
  cadeia nome
  inteiro magic_level, distance_figthing, magic_level_efetivo, distance_figthing_efetivo
  const inteiro bonus_magic_level = +5, bonus_skill_distance = +10 
  logico pode_usar_magia, pode_usar_arma

  funcao inicio() {

    escreva("--- Teste de Skills Avançadas (Tíbia) ----\n")
    escreva("Nome do Personagem:")
    leia(nome)
    escreva("Magic level atual:")
    leia(magic_level)
    escreva("Distance Fighting atual:")
    leia(distance_figthing)

    magic_level_efetivo=(magic_level+bonus_magic_level)
    distance_figthing_efetivo=(distance_figthing+bonus_skill_distance)
    pode_usar_magia=(magic_level>magic_level_requerido_magia)
    pode_usar_arma=(distance_figthing>skill_minima_arma)


    escreva("--- Relatório de Skills Efetivas para Arqueira Veloz ---\n")
    escreva("Magic Level Efetivo (com bônus +5):" , magic_level_efetivo, "\n")
    escreva("Distance Fighting Efetivo (com bônus +10):" , distance_figthing_efetivo, "\n")
    escreva("Pode usar a Magiade ML 15?" , pode_usar_magia, "\n")
    escreva("Pode usar a Arma de Skill 70?" , pode_usar_arma, "\n")



    
  }
}
