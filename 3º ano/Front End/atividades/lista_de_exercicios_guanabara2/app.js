function ex001()
{
    alert("Olá, Mundo!");
}

function ex002()
{
    let nome = document.getElementById("input1-ex002").value;

    let campoResultado = document.getElementById('outnput-ex002');
    campoResultado.textContent =  (`Olá ${nome}, é um prazer te conhecer!`);
}

function ex003()
{
    let nome = document.getElementById("input1-ex003").value;
    let salario =parseFloat (document.getElementById("input2-ex003").value);

    let campoResultado = document.getElementById('outnput-ex003');
    campoResultado.innerHTML =  `O funcionário ${nome} tem um salário de R$${salario} em Junho.`;
}

function ex004()
{
    let n1 = parseInt(document.getElementById("input1-ex004"). value);
    let n2 = parseInt(document.getElementById("input2-ex004"). value);
    let resultado = n1 + n2;

    let campoResultado = document.getElementById('outnput-ex004');
    campoResultado.textContent =  (`A soma entre ${n1} e ${n2} é igual a ${resultado}.`);
}

function ex005()
{
    let n1 = parseFloat(document.getElementById("input1-ex005"). value);
    let n2 = parseFloat(document.getElementById("input2-ex005"). value);
    let resultado = (n1 + n2)/2;

    let campoResultado = document.getElementById('outnput-ex005');
    campoResultado.textContent =  (`A média entre ${n1} e ${n2} é igual a ${resultado}.`);
}

function ex006()
{
    let n1 = parseInt(document.getElementById("input1-ex006"). value);
    let ant = n1 - 1;
    let sucess = n1 + 1;

    let campoResultado = document.getElementById('outnput-ex006');
    campoResultado.textContent =  (`O antecessor de ${n1} é ${ant} e o Sucessor é  ${sucess}.`);
}

function ex007()
{
    let n1 = parseInt(document.getElementById("input1-ex007"). value);
    let dobro = n1 * 2;
    let terco = n1 / 3;

    let campoResultado = document.getElementById('outnput-ex007');
    campoResultado.textContent =  (`O Dobro de ${n1} é ${dobro} e a Terça parte de ${n1} é  ${terco}.`);
}

function ex008()
{
    let n1 = parseFloat(document.getElementById("input1-ex008"). value);
    let km = n1 /1000;
    let hm = n1 / 100;
    let dam = n1 / 10;
    let dm = n1 * 10;
    let cm = n1 * 100;
    let mm = n1 * 1000;

    let campoResultado = document.getElementById('outnput-ex008');
    campoResultado.textContent = (`
        ${km}Km 
        ${hm}Hm
        ${dam}Dam 
        ${dm}dm
        ${cm}cm
        ${mm}mm.
    `);
}

function ex009()
{
    let n1 = parseFloat(document.getElementById("input1-ex009"). value);
    let dolar = n1 / 3.45;

    let campoResultado = document.getElementById('outnput-ex009');
    campoResultado.textContent =  (`Você pode comprar com R$${n1}: ${dolar} dólares.`);
}

function ex010()
{
    let n1 = parseFloat(document.getElementById("input1-ex010"). value);
    let n2 = parseFloat(document.getElementById("input2-ex010"). value);
    let area = (n1 * n2) / 2;

    let campoResultado = document.getElementById('outnput-ex010');
    campoResultado.textContent =  (`Você pode pintar essa parede com a altura de  ${n1}m² e largura ${n2}, poderá usar ${area}l de tinta(s).`);
}

function ex011()
{
    let a = parseFloat(document.getElementById("input1-ex011"). value);
    let b = parseFloat(document.getElementById("input2-ex011"). value);
    let c = parseFloat(document.getElementById("input3-ex011"). value);
    let delta = (b * b) - (4 * a * c);

    let campoResultado = document.getElementById('outnput-ex011');
    campoResultado.textContent =  (`O valor de Delta é ${delta}.`);
}

function ex012()
{
    let preco = parseFloat(document.getElementById("input1-ex012").value);
    let precoTotal = (preco - (preco*0.05));

    let campoResultado = document.getElementById("outnput-ex012");
    campoResultado.textContent = (`O valor do produto que é R$ ${preco} com o desconto de 5% será ${precoTotal}.`);
}

function ex013()
{
    let salario = parseFloat(document.getElementById("input1-ex013").value);
    let salarioNovo = (salario + (salario*0.15));

    let campoResultado = document.getElementById("outnput-ex013");
    campoResultado.textContent = (`O valor do salario do funcionário é de R$ ${salario} e com o aumento de 15% será ${salarioNovo}.`);
}

function ex014()
{
    let dias = parseInt(document.getElementById("input1-ex014").value);
    let km = parseFloat(document.getElementById("input2-ex014").value);
    let aluguel = (dias * 90) + (km * 0.20);

    let campoResultado = document.getElementById("outnput-ex014");
    campoResultado.textContent = (`O valor do aluguel do carro será R$ ${aluguel}.`);
}

function ex015()
{
    let dias = parseFloat(document.getElementById("input1-ex015").value);
    let salario = ((8 * 25) * dias);

    let campoResultado = document.getElementById("outnput-ex015");
    campoResultado.textContent = (`O valor do salario do funcionário será R$ ${salario}.`);
}

function ex016()
{
    let cigarroDias = parseInt(document.getElementById("input1-ex016").value);
    let anosFumo = parseInt(document.getElementById("input2-ex016").value);
    let diasVida = (cigarroDias * anosFumo * 12) * 10;

    let campoResultado = document.getElementById("outnput-ex016");
    campoResultado.textContent = (`Você perdeu ${diasVida} dias de vida.`);
}