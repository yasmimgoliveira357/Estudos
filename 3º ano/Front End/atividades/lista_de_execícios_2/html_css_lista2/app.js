//Ex001

function ex001()
{
    let titulo = document.querySelector('h1');
    titulo.innerHTML = 'Hora do Desafio';
}

//Ex002

function ex002()
{
    console.log ('Botão foi clicado!');
}

//Ex003

function ex003()
{
    alert("Eu amo JS!");
}

//Ex004

function ex004()
{
  let cidade = prompt ("Fale uma cidade do Brasil:");
 alert(`Estive em ${cidade} e lembrei de você.`)
}

//Ex005

function ex005()
{
    let text1 = prompt ("Fale um número:");
    let text2 = prompt ("Fale outro número:");

    let n1 = parseInt(text1);
    let n2 = parseInt(text2);

    let result = n1 + n2;
    alert(`O resultado da soma é: ${result}`);
}

//Ex006

function ex006()
{
    console.log('Olá Mundo!')
}

//Ex007

function ex007(id)
{
    let nome = document.getElementById('inputTexto1').value;
    console.log(`Olá ${nome}!`);
}

//Ex008

function ex008(id)
{
    let numero = document.getElementById('inputNumberex008');
    let resultado = numero * 2; 
    let valor = document.getElementById('resultado').value;
}

//Ex009

function ex009()
{
   let n1 = parseFloat(document.getElementById('inputNumber2').value);
   let n2 = parseFloat(document.getElementById('inputNumber3').value);
   let n3 = parseFloat(document.getElementById('inputNumber4').value);

   let resultado = (n1 + n2 + n3) / 3;
   let valor1 = document.getElementById("resultado2");
    valor.textContent = (`Média: ${resultado}`)
}

function ex010()
{
    let n1 = parseInt(document.getElementById('inputNumber5'). value);
    let n2 = parseInt(document.getElementById('inputNumber6'). value);

    if(n1 > n2)
    {
        let resultado = document.getElementById('resultado3');
        resultado.textContent = (`Maior: ${n1}`);
    }
    else
    {
        let resultado = document.getElementById('resultado3');
        resultado.textContent = (`Maior: ${n2}`);
    }
}

function ex011()
{
    let n1 = parseInt((document.getElementById("inputNumber7").value));
    let resultado = n1 * n1;

    let valor2 = document.getElementById('resultado4');
    valor.textContent = (`Multiplicação: ${resultado}`);
}

function ex012()
{
    let alt = parseFloat(document.getElementById("inputNumber8").value);
    let peso = parseFloat(document.getElementById("inputNumber9").value);

    let imc = peso/(alt*alt);

    let valor3 = document.getElementById('resultado5');
    valor3.textContent = (`Imc: ${imc}`);
}

function ex013()
{
    let n1 = parseInt(document.getElementById("inputNumber10").value);
    let resultado = 1;

    for (i = 1; i <= n1 ; i++) 
    {
        resultado *= i;
    }

    let campoResultado = document.getElementById('resultado6');
    campoResultado.textContent = (`Fatorial = ${resultado}`);
}

function ex014()
{
    let dolar = parseFloat(document.getElementById("inputNumber11").value);
    let resultado = dolar * 4.80;

    let campoResultado = document.getElementById('resultado7');
    campoResultado.textContent = (`${dolar} dolares equivale a R$ ${resultado}`);
}

function ex015()
{
    let alt = parseFloat(document.getElementById("inputNumber12").value);
    let larg = parseFloat(document.getElementById("inputNumber13").value);
    let area = alt * larg;
    let perimetro = (alt*2)+(larg*2);

    campoResultado = document.getElementById('resultado8');
    campoResultado.textContent = (`A área desse retângulo é de ${area}m² e o perímetro é de ${perimetro}m.`);
}

function ex016()
{
    let raio = parseFloat(document.getElementById("inputNumber14").value);
    let area = 3.14 * (raio*raio);
    let perimetro = 2 * 3.14 * raio;

    campoResultado = document.getElementById('resultado9');
    campoResultado.textContent = (`A área dessa circunferência é de ${area}m² e o perímetro é de ${perimetro}m.`);
}

function ex017()
{
    let n1 = parseInt(document.getElementById("inputNumber15").value);
    for (let i = 1; i <= 10; i++) 
    {
        let resultado = n1 * i;
    }

    campoResultado = document.getElementById('resultado10');
    campoResultado.textContent = (`A Tabuada desse número é: ${resultado}.`);
}






















