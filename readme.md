# Sistema de Cadastro — Lojas Brincos e Companhia

## Sobre o projeto

Este projeto foi desenvolvido como atividade acadêmica com o objetivo de praticar os conceitos de **scripts lado servidor** e o uso do **PHP com o método POST**.

O sistema simula um cadastro de novos colaboradores das Lojas Brincos e Companhia. O usuário preenche um formulário com seus dados e, após o envio, o PHP recebe as informações e apresenta uma página de confirmação com uma mensagem personalizada.

## Informações cadastradas

O formulário solicita:

* Nome completo;
* Idade;
* Profissão;
* Salário pretendido;
* Experiência anterior.

## Tecnologias utilizadas

* HTML5
* CSS3
* PHP
* XAMPP
* Apache

## Arquivos do projeto

* `cadastro.html` — contém o formulário para preenchimento dos dados.
* `processaCadastro.php` — recebe os dados enviados pelo formulário através do método POST, armazena as informações em variáveis e apresenta os dados cadastrados.
* `style.css` — responsável pela estilização do formulário.

## Funcionamento

O usuário acessa o formulário, preenche as informações solicitadas e clica no botão **Enviar**.

Os dados são enviados para o arquivo `processaCadastro.php` utilizando o método `POST`. O PHP recebe cada informação através de `$_POST`, armazena os valores em variáveis e apresenta os dados na página de confirmação.

Ao final, o sistema apresenta uma mensagem personalizada utilizando o nome, a profissão e a experiência informados no cadastro.

## Ambiente de execução

Para executar o projeto localmente, é necessário utilizar um servidor que permita a execução do PHP. Neste projeto foi utilizado o **XAMPP**, com o Apache ativo.

Os arquivos devem ser colocados dentro da pasta `htdocs` do XAMPP.

Exemplo:

```text
C:\xampp\htdocs\
```

Depois, o formulário pode ser acessado pelo navegador através de:

```text
http://localhost/cadastro.html
```
