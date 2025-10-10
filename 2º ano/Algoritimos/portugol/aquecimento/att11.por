programa {

real a, b, c, delta, bhaskara

  funcao inicio() 
  {
    
    escreva("Resolva a equação do segundo grau: ax² + bx + c = 0 \n")

    escreva("Valor de A: ")
    leia(a)
    escreva("Valor de B: ")
    leia(b)
    escreva("Valor de C: ")
    leia(c)

    delta=(b*b)-4*a*c

    escreva("Delta é igual a: ", delta, "\n")

    bhaskara=(-b)+(-23)/2*a
    bhaskara=(-b)-(-23)/2*a

    escreva("o valor da Equação de Segundo Grau é ", bhaskara, "\n")

  }
}
