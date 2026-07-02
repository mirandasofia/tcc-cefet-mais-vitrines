# Mais Vitrines

Mais Vitrines é um projeto acadêmico de aplicação web desenvolvido em PHP para funcionar como uma vitrine virtual voltada ao segmento de moda. A proposta do sistema é aproximar consumidores e lojas, permitindo que produtos, promoções e vitrines de estabelecimentos sejam apresentados em um ambiente digital simples, com navegação por categorias e recursos de interação entre usuário final e comerciante.

O projeto foi construído para execução local em ambiente XAMPP, utilizando PHP, MySQL, HTML, CSS, JavaScript, jQuery e Materialize CSS. A pasta `Texto` contém o arquivo `TCC - Mais Vitrines.pdf`, que documenta o trabalho acadêmico usado como base conceitual do sistema.

## Objetivo do projeto

O objetivo do Mais Vitrines é oferecer uma plataforma de divulgação de produtos e lojas, funcionando como uma vitrine online em que o consumidor pode visualizar itens disponíveis, navegar por categorias de moda, consultar promoções e buscar produtos de interesse. Para o comerciante, o sistema oferece uma área autenticada para cadastrar produtos, inserir imagens e divulgar ofertas.

A aplicação busca representar uma alternativa digital para o modelo tradicional de vitrine física. Em vez de depender apenas da exposição presencial dos produtos, a loja pode disponibilizar informações como nome, descrição, preço, categoria, imagem e promoções em uma interface web. O consumidor, por sua vez, consegue explorar essas informações antes de decidir visitar ou contatar um estabelecimento.

## Funcionalidades principais

- Página inicial com banners, lojas em destaque e produtos em destaque.
- Navegação por categorias de moda:
  - Moda feminina.
  - Moda masculina.
  - Moda infantil.
  - Moda infanto-juvenil.
- Área de promoções.
- Página de produtos mais visitados.
- Visualização individual de produto.
- Cadastro de usuários.
- Login com sessão PHP.
- Área para usuário comum.
- Área para usuário comercial.
- Cadastro de produtos por comerciantes.
- Upload de imagens de produtos.
- Cadastro de cupons/promocões.
- Registro e consulta de intenção de compra por nome de produto e localização.
- Layout responsivo baseado em Materialize CSS.

## Perfis de uso

O sistema diferencia dois tipos principais de uso:

### Consumidor

O consumidor acessa a vitrine, navega pelos produtos e categorias, visualiza promoções e pode registrar uma busca por um produto desejado. Essa busca considera informações como o item procurado e o endereço/localização de compra, permitindo relacionar a intenção do usuário com produtos e lojas cadastrados.

### Comerciante

O comerciante acessa uma área restrita após login e pode cadastrar novas publicações de produtos. O cadastro inclui categoria, tipo, nome, descrição, preço e imagem. Também há fluxo para cadastro de cupons/promocões, permitindo destacar ofertas dentro da aplicação.

## Estrutura do projeto

```text
.
├── css/                    Arquivos de estilo, incluindo Materialize e estilos próprios
├── fonts/                  Fontes usadas pelo Materialize/Roboto
├── icons/                  Ícones SVG de redes sociais
├── images/                 Imagens fixas da interface, banners, logos e avatares
├── imgs/                   Imagens de produtos enviadas/cadastradas
├── js/                     JavaScript, jQuery e Materialize
├── nbproject/              Configurações do projeto no NetBeans
├── php/                    Arquivos auxiliares de configuração e cadastro
├── Texto/                  Documento acadêmico do TCC em PDF
├── config-exemple          Modelo de configuração de conexão com MySQL e função de upload
├── home.php                Página principal da aplicação
├── index.php               Tela inicial/cadastro/login
├── login.php               Processamento de autenticação
├── logado-comercial.php    Área autenticada do usuário comercial
├── logado-usuario.php      Área autenticada do usuário comum
├── cadastroProdutos.php    Processamento de cadastro de produtos
├── cadastroCupom.php       Processamento de cadastro de cupons
├── registraPesquisa.php    Consulta por desejo/intenção de compra
├── produto.php             Página de detalhe de produto
├── promocoes.php           Página de promoções
└── categoria*.php          Páginas de listagem por categoria
```

## Tecnologias utilizadas

- PHP.
- MySQL.
- HTML5.
- CSS3.
- JavaScript.
- jQuery.
- Materialize CSS.
- XAMPP/Apache.
- NetBeans, conforme a pasta `nbproject`.

## Banco de dados

A conexão com o banco deve ser criada localmente a partir do arquivo `config-exemple`. Esse arquivo funciona como modelo seguro para o repositório: ele mostra quais variáveis precisam existir, mas não deve conter senhas reais de ambiente.

Para configurar o projeto em uma máquina local, copie o exemplo para `config.php`:

```powershell
Copy-Item config-exemple config.php
```

Depois edite o `config.php` copiado com os dados do seu MySQL local. O arquivo final usado pela aplicação deve manter os valores abaixo, ajustados conforme o ambiente:

```php
$SERVIDOR = "localhost";
$USUARIO = "root";
$SENHA = "";
$BANCO = "tcc";
$PORT = 3306;
```

O `config.php` local não deve ser enviado para o repositório, porque pode conter usuário, senha, porta ou nome de banco específicos da sua máquina. Mantenha versionado apenas o `config-exemple`.

Pelas consultas presentes no código, o sistema espera tabelas como:

- `usuarios`
- `pessoa_juridica`
- `pessoa_fisica`
- `cadastroproduto`
- `cupom`
- `images`

Não há, nesta pasta, um arquivo SQL de criação do banco identificado durante a organização do repositório. Para executar o projeto em outro ambiente, é necessário recriar a base `tcc` e suas tabelas de acordo com os campos usados nos arquivos PHP.

## Como executar localmente

1. Instale e inicie o XAMPP.
2. Ative os serviços Apache e MySQL.
3. Coloque a pasta do projeto em:

```text
C:\xampp\htdocs\tcc
```

4. Crie no MySQL um banco de dados chamado `tcc`.
5. Configure as tabelas esperadas pelo sistema.
6. Copie `config-exemple` para `config.php`.
7. Confira os dados de conexão no `config.php` local.
8. Acesse no navegador:

```text
http://localhost/tcc/
```

ou diretamente:

```text
http://localhost/tcc/home.php
```

## Remover config.php do repositório remoto

Se o arquivo `config.php` já foi enviado para o repositório remoto, remova-o do controle de versão sem apagar a sua cópia local:

```bash
git rm --cached config.php
```

Em seguida, adicione o arquivo ao `.gitignore` para evitar novos commits acidentais:

```bash
echo config.php >> .gitignore
```

Depois registre e envie a alteração:

```bash
git add .gitignore
git commit -m "Remove config local do versionamento"
git push
```

Se o arquivo versionado estiver em outro caminho, como `php/config.php`, substitua o caminho nos comandos. Por exemplo:

```bash
git rm --cached php/config.php
```

Esses comandos removem o arquivo dos próximos commits e do repositório remoto após o `git push`, mas preservam o arquivo local. Se alguma senha real já foi enviada ao remoto, troque essa senha no banco de dados, porque remover o arquivo do commit mais recente não apaga automaticamente o segredo do histórico antigo do Git.

## Fluxo geral da aplicação

1. O visitante acessa a vitrine pública.
2. O sistema exibe banners, lojas em destaque e produtos cadastrados.
3. O usuário navega por categorias, promoções ou produtos mais visitados.
4. O usuário pode acessar a tela de login/cadastro.
5. Após autenticação, o usuário é direcionado para uma área autenticada.
6. Comerciantes podem cadastrar produtos e cupons.
7. Produtos cadastrados são exibidos nas vitrines e páginas de categoria.
8. Consumidores podem buscar produtos desejados por item e localização.

## Observações importantes

- O projeto usa consultas SQL montadas diretamente por concatenação de strings.
- As senhas são comparadas diretamente com os valores armazenados no banco.
- O upload de imagens grava arquivos na pasta `imgs/`.
- Algumas páginas contêm textos com problemas de codificação de caracteres.
- Algumas funcionalidades parecem ter sido prototipadas para fins acadêmicos e podem exigir ajustes antes de uso em produção.

## Contexto acadêmico

Este repositório reúne os arquivos do projeto Mais Vitrines e o documento do trabalho de conclusão de curso disponível em `Texto/TCC - Mais Vitrines.pdf`. O sistema representa a implementação prática da proposta apresentada no trabalho: uma solução web para divulgação de vitrines, produtos e promoções, aproximando consumidores e estabelecimentos comerciais por meio de uma plataforma digital.
