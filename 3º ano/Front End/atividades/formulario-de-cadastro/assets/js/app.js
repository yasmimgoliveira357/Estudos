async function buscarEnderecos(cep){

    try
    {
        var consultaCep = await fetch(`https://viacep.com.br/ws/${cep}/json/`);
        var consultaCepConvertida = await consultaCep.json();
        if (consultaCepConvertida.erro)
        {
            throw new Error ('CEP não encontrado');
        }   
        console.log(consultaCepConvertida);
        return consultaCepConvertida;
    }
    catch (error)
    {
        console.log(error);
    }
}

let ceps = ['35188000', '35185000', '35188002'];
let conjuntoCeps = ceps.map(cep => buscarEnderecos(cep));

Promise.all(conjuntoCeps).then(respostas => {
    console.log(respostas);
})
