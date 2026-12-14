<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OcorrenciasRegistradas extends Model
{
    protected $table = 'ocorrencias_registradas';

    protected $fillable = [
        'numero',
        'unidade_id',
        'data_ocorrencia',
        'nome_paciente',
        'data_relato',
        'data_internacao',
        'idade',
        'turno',
        'registro',
        'processo_id',
        'origem_id',
        'chamados',
        'notificacao_id',
        'data_nascimento',
        'ocorrencia_id',
        'tipo_classificacao_descricao',
        'descricao_id',
        'descricao_evento',
        'acao_corretiva',
        'data_acao_corretiva',
        'responsavel_acao',
        'classificacao_ocorrencia_id',
        'classificacao_dano_id',
        'tipo_incidente_id',
        'processo_tipo_incidente_id',
        'problema_tipo_incidente_id',
        'anexo',
        'anexo_secundario',
        'gestor',
        'unidade',
        'created_at',
        'updated_at',
        'status',
        'code_reference',
        'n_notivisa',
        'funcionario_id'
    ];
}
