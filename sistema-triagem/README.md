# Sistema de Triagem - Washington Group

## Requisitos
- PHP 7+
- Apache com mod_rewrite ativado

## Instalação
1. Clonar repositório
2. Colocar na pasta htdocs (XAMPP)
3. Ativar mod_rewrite
4. Acessar: http://localhost/sistema-triagem/

## Rotas
/ → redireciona para /questionario
/questionario → formulário
/processar → processamento
/resultado → resultado
/pessoas-identificadas → listagem

## Observações
- Dados salvos em dados.json
- Não utiliza banco de dados