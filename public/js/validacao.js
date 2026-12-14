function validar(valor) {
    var valida = true;
    // Aba 1: ETAPA 1
    var x = document.getElementById('macroarea_id').value;
    var y = document.getElementById('setor_id').value;    
    var z = document.getElementById('setor_ot').value;

    if(x === "") {
        $('.nav-tabs a[href="#tabs1"]').tab('show');
        alert('Informe o Setor de Atuação!'); 
        valida = false;
        const proximaAbaEl = document.querySelector('#tab1');
        const tab = new bootstrap.Tab(proximaAbaEl);
        $('#tab1').tab.show();
    } else if (x !== "" && y === "" && x === "7" && z === "") {
        $('.nav-tabs a[href="#tabs1"]').tab('show');
        alert('Informe o Setor Específico!');
        valida = false;
        const proximaAbaEl = document.querySelector('#tab1');
        const tab = new bootstrap.Tab(proximaAbaEl);
        $('#tab1').tab.show();
    } 
    
    var x2 = document.getElementById('grupo_id').value;
    var y2 = document.getElementById('cargo_id').value;    
    var z2 = document.getElementById('cargo_ot').value;

    if(x2 === "") {
        $('.nav-tabs a[href="#tabs1"]').tab('show');
        alert('Informe o Grupo Profissional!'); 
        valida = false;
    } else if (x2 !== "" && y2 === "" && x2 === "7" && z2 === "") {
        $('.nav-tabs a[href="#tabs1"]').tab('show');
        alert('Informe o seu Cargo/Função!');
        valida = false;
    }

    // Aba2: ETAPA 2
    if(valida) {
        var pg3 = document.getElementById('etapa2_3').value;
        var pg4 = document.getElementById('etapa2_4').value;
        var pg5 = document.getElementById('etapa2_5').value;
        var pg6 = document.getElementById('etapa2_6').value;
        var pg7 = document.getElementById('etapa2_7').value;
        var pg8 = document.getElementById('etapa2_8').value;
        var pg9 = document.getElementById('etapa2_9').value;
        
        if(pg3 == "") {
            $('.nav-tabs a[href="#tabs2"]').tab('show');
            alert('Responda a Pergunta 3 da Etapa 2!');
            valida = false;
        } else if (pg4 == "") {
            $('.nav-tabs a[href="#tabs2"]').tab('show');
            alert('Responda a Pergunta 4 da Etapa 2!');
            valida = false;
        } else if (pg5 == "") {
            $('.nav-tabs a[href="#tabs2"]').tab('show');
            alert('Responda a Pergunta 5 da Etapa 2!');
            valida = false;
        } else if (pg6 == "") {
            $('.nav-tabs a[href="#tabs2"]').tab('show');
            alert('Responda a Pergunta 6 da Etapa 2!');
            valida = false;
        } else if (pg7 == "") {
            $('.nav-tabs a[href="#tabs2"]').tab('show');
            alert('Responda a Pergunta 7 da Etapa 2!');
            valida = false;
        } else if (pg8 == "") {
            $('.nav-tabs a[href="#tabs2"]').tab('show');
            alert('Responda a Pergunta 8 da Etapa 2!');
            valida = false;
        } else if (pg9 == "") {
            $('.nav-tabs a[href="#tabs2"]').tab('show');
            alert('Responda a Pergunta 9 da Etapa 2!');
            valida = false;
        }
    } 
    
    if(valida) {
        var dm1 = document.getElementById('etapa3_1').value;
        var dm2 = document.getElementById('etapa3_2').value;
        var dm3 = document.getElementById('etapa3_3').value;
        var dm4 = document.getElementById('etapa3_4').value;
        var dm5 = document.getElementById('etapa3_5').value;
        var dm6 = document.getElementById('etapa3_6').value;
        var dm7 = document.getElementById('etapa3_7').value;
        var dm8 = document.getElementById('etapa3_8').value;
        var dm9 = document.getElementById('etapa3_9').value;
        var dm10 = document.getElementById('etapa3_10').value;
        var dm11 = document.getElementById('etapa3_11').value;
        var dm12 = document.getElementById('etapa3_12').value;
        var dm13 = document.getElementById('etapa3_13').value;
        var dm14 = document.getElementById('etapa3_14').value;
        var dm15 = document.getElementById('etapa3_15').value;
        var dm16 = document.getElementById('etapa3_16').value;
        var dm17 = document.getElementById('etapa3_17').value;
        var dm18 = document.getElementById('etapa3_18').value;
        var dm19 = document.getElementById('etapa3_19').value;
        var dm20 = document.getElementById('etapa3_20').value;
        var dm21 = document.getElementById('etapa3_21').value;
        var dm22 = document.getElementById('etapa3_22').value;
        var dm23 = document.getElementById('etapa3_23').value;
        var dm24 = document.getElementById('etapa3_24').value;
        var dm25 = document.getElementById('etapa3_25').value;
        var dm26 = document.getElementById('etapa3_26').value;
        var dm27 = document.getElementById('etapa3_27').value;
        var dm28 = document.getElementById('etapa3_28').value;
        var dm29 = document.getElementById('etapa3_29').value;
        var dm30 = document.getElementById('etapa3_30').value;
        var dm31 = document.getElementById('etapa3_31').value;
        var dm32 = document.getElementById('etapa3_32').value;
        var dm33 = document.getElementById('etapa3_33').value;
        var dm34 = document.getElementById('etapa3_34').value;
        var dm35 = document.getElementById('etapa3_35').value;
        var dm36 = document.getElementById('etapa3_36').value;
        var dm37 = document.getElementById('etapa3_37').value;
        var dm38 = document.getElementById('etapa3_38').value;
        var dm39 = document.getElementById('etapa3_39').value;
        var dm40 = document.getElementById('etapa3_40').value;

        if(dm1 == "") {
            $('.nav-tabs a[href="#tabs3"]').tab('show');
            alert('Responda a Pergunta 1 da Etapa 3!');
            valida = false;
        } else if (dm2 == "") {
            $('.nav-tabs a[href="#tabs3"]').tab('show');
            alert('Responda a Pergunta 2 da Etapa 3!');
            valida = false;
        } else if (dm3 == "") {
            $('.nav-tabs a[href="#tabs3"]').tab('show');
            alert('Responda a Pergunta 3 da Etapa 3!');
            valida = false;
        } else if (dm4 == "") {
            $('.nav-tabs a[href="#tabs3"]').tab('show');
            alert('Responda a Pergunta 4 da Etapa 3!');
            valida = false;
        } else if (dm5 == "") {
            $('.nav-tabs a[href="#tabs3"]').tab('show');
            alert('Responda a Pergunta 5 da Etapa 3!');
            valida = false;
        } else if (dm6 == "") {
            $('.nav-tabs a[href="#tabs3"]').tab('show');
            alert('Responda a Pergunta 6 da Etapa 3!');
            valida = false;
        } else if (dm7 == "") {
            $('.nav-tabs a[href="#tabs3"]').tab('show');
            alert('Responda a Pergunta 7 da Etapa 3!');
            valida = false;
        } else if (dm8 == "") {
            $('.nav-tabs a[href="#tabs3"]').tab('show');
            alert('Responda a Pergunta 8 da Etapa 3!');
            valida = false;
        } else if (dm9 == "") {
            $('.nav-tabs a[href="#tabs3"]').tab('show');
            alert('Responda a Pergunta 9 da Etapa 3!');
            valida = false;
        } else if(dm10 == "") {
            $('.nav-tabs a[href="#tabs3"]').tab('show');
            alert('Responda a Pergunta 10 da Etapa 3!');
            valida = false;
        } else if(dm11 == "") {
            $('.nav-tabs a[href="#tabs3"]').tab('show');
            alert('Responda a Pergunta 11 da Etapa 3!');
            valida = false;
        } else if (dm12 == "") {
            $('.nav-tabs a[href="#tabs3"]').tab('show');
            alert('Responda a Pergunta 12 da Etapa 3!');
            valida = false;
        } else if (dm13 == "") {
            $('.nav-tabs a[href="#tabs3"]').tab('show');
            alert('Responda a Pergunta 13 da Etapa 3!');
            valida = false;
        } else if (dm14 == "") {
            $('.nav-tabs a[href="#tabs3"]').tab('show');
            alert('Responda a Pergunta 14 da Etapa 3!');
            valida = false;
        } else if (dm15 == "") {
            $('.nav-tabs a[href="#tabs3"]').tab('show');
            alert('Responda a Pergunta 15 da Etapa 3!');
            valida = false;
        } else if (dm16 == "") {
            $('.nav-tabs a[href="#tabs3"]').tab('show');
            alert('Responda a Pergunta 16 da Etapa 3!');
            valida = false;
        } else if (dm17 == "") {
            $('.nav-tabs a[href="#tabs3"]').tab('show');
            alert('Responda a Pergunta 17 da Etapa 3!');
            valida = false;
        } else if (dm18 == "") {
            $('.nav-tabs a[href="#tabs3"]').tab('show');
            alert('Responda a Pergunta 18 da Etapa 3!');
            valida = false;
        } else if (dm19 == "") {
            $('.nav-tabs a[href="#tabs3"]').tab('show');
            alert('Responda a Pergunta 19 da Etapa 3!');
            valida = false;
        } else if(dm20 == "") {
            $('.nav-tabs a[href="#tabs3"]').tab('show');
            alert('Responda a Pergunta 20 da Etapa 3!');
            valida = false;
        } else if(dm21 == "") {
            $('.nav-tabs a[href="#tabs3"]').tab('show');
            alert('Responda a Pergunta 21 da Etapa 3!');
            valida = false;
        } else if (dm22 == "") {
            $('.nav-tabs a[href="#tabs3"]').tab('show');
            alert('Responda a Pergunta 22 da Etapa 3!');
            valida = false;
        } else if (dm23 == "") {
            $('.nav-tabs a[href="#tabs3"]').tab('show');
            alert('Responda a Pergunta 23 da Etapa 3!');
            valida = false;
        } else if (dm24 == "") {
            $('.nav-tabs a[href="#tabs3"]').tab('show');
            alert('Responda a Pergunta 24 da Etapa 3!');
            valida = false;
        } else if (dm25 == "") {
            $('.nav-tabs a[href="#tabs3"]').tab('show');
            alert('Responda a Pergunta 25 da Etapa 3!');
            valida = false;
        } else if (dm26 == "") {
            $('.nav-tabs a[href="#tabs3"]').tab('show');
            alert('Responda a Pergunta 26 da Etapa 3!');
            valida = false;
        } else if (dm27 == "") {
            $('.nav-tabs a[href="#tabs3"]').tab('show');
            alert('Responda a Pergunta 27 da Etapa 3!');
            valida = false;
        } else if (dm28 == "") {
            $('.nav-tabs a[href="#tabs3"]').tab('show');
            alert('Responda a Pergunta 28 da Etapa 3!');
            valida = false;
        } else if (dm29 == "") {
            $('.nav-tabs a[href="#tabs3"]').tab('show');
            alert('Responda a Pergunta 29 da Etapa 3!');
            valida = false;
        } else if(dm30 == "") {
            $('.nav-tabs a[href="#tabs3"]').tab('show');
            alert('Responda a Pergunta 30 da Etapa 3!');
            valida = false;
        } else if(dm31 == "") {
            $('.nav-tabs a[href="#tabs3"]').tab('show');
            alert('Responda a Pergunta 31 da Etapa 3!');
            valida = false;
        } else if (dm32 == "") {
            $('.nav-tabs a[href="#tabs3"]').tab('show');
            alert('Responda a Pergunta 32 da Etapa 3!');
            valida = false;
        } else if (dm33 == "") {
            $('.nav-tabs a[href="#tabs3"]').tab('show');
            alert('Responda a Pergunta 33 da Etapa 3!');
            valida = false;
        } else if (dm34 == "") {
            $('.nav-tabs a[href="#tabs3"]').tab('show');
            alert('Responda a Pergunta 34 da Etapa 3!');
            valida = false;
        } else if (dm35 == "") {
            $('.nav-tabs a[href="#tabs3"]').tab('show');
            alert('Responda a Pergunta 35 da Etapa 3!');
            valida = false;
        } else if (dm36 == "") {
            $('.nav-tabs a[href="#tabs3"]').tab('show');
            alert('Responda a Pergunta 36 da Etapa 3!');
            valida = false;
        } else if (dm37 == "") {
            $('.nav-tabs a[href="#tabs3"]').tab('show');
            alert('Responda a Pergunta 37 da Etapa 3!');
            valida = false;
        } else if (dm38 == "") {
            $('.nav-tabs a[href="#tabs3"]').tab('show');
            alert('Responda a Pergunta 38 da Etapa 3!');
            valida = false;
        } else if (dm39 == "") {
            $('.nav-tabs a[href="#tabs3"]').tab('show');
            alert('Responda a Pergunta 39 da Etapa 3!');
            valida = false;
        } else if (dm40 == "") {
            $('.nav-tabs a[href="#tabs3"]').tab('show');
            alert('Responda a Pergunta 40 da Etapa 3!');
            valida = false;
        }
    } 
    
    // Aba1: DIVERSIDADE

    if(valida) {
        var dm41 = document.getElementById('etapa4_41').value;
        var dm42 = document.getElementById('etapa4_42').value;
        var dm43 = document.getElementById('etapa4_43').value;
        
        if (dm41 == "") {
            $('.nav-tabs a[href="#tabs4"]').tab('show');
            alert('Responda a Pergunta 41 da Etapa 4!');
            valida = false;
        } else if (dm42 == "") {
            $('.nav-tabs a[href="#tabs4"]').tab('show');
            alert('Responda a Pergunta 42 da Etapa 4!');
            valida = false;
        } else if (dm43 == "") {
            $('.nav-tabs a[href="#tabs4"]').tab('show');
            alert('Responda a Pergunta 43 da Etapa 4!');
            valida = false;
        }
    } 
    
    // Aba 2: DADOS PESSOAIS

    if(valida) {
        var perg5_1 = document.getElementById('etapa5_1').value;
        var perg5_2 = document.getElementById('etapa5_2').value;
        var perg5_3 = document.getElementById('etapa5_3').value;
        var perg5_4 = document.getElementById('etapa5_4').value;
        var perg5_5 = document.getElementById('etapa5_5').value;

        if(perg5_1 == "") {
            $('.nav-tabs a[href="#tabs5"]').tab('show');
            alert('Responda a Pergunta 1 da Etapa 5!');
            valida = false;
        } else if(perg5_2 == "") {
            $('.nav-tabs a[href="#tabs5"]').tab('show');
            alert('Responda a Pergunta 2 da Etapa 5!');
            valida = false;
        } else if(perg5_3 == "") {
            $('.nav-tabs a[href="#tabs5"]').tab('show');
            alert('Responda a Pergunta 3 da Etapa 5!');
            valida = false;
        } else if(perg5_4 == "") {
            $('.nav-tabs a[href="#tabs5"]').tab('show');
            alert('Responda a Pergunta 4 da Etapa 5!');
            valida = false;
        } else if(perg5_5 == "") {
            $('.nav-tabs a[href="#tabs5"]').tab('show');
            alert('Responda a Pergunta 5 da Etapa 5!');
            valida = false;
        }
    } 
}