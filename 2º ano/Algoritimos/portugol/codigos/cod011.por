programa {

  real prec1, prec2
  logico total, pc_total

  funcao inicio() {
    
  escreva("Preço do produto A:")
  leia(prec1)
  escreva("Preço do produto B:")
  leia(prec2)

  pc_total=(prec1 < prec2)
  total=(prec1==prec2)

  escreva("\n Produto A é mais barato que B?" , pc_total)
  escreva("\n Os preços são iguais?" , total)

  }
}
