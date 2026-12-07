# Numero Area Extenso

[![Latest Version on Packagist](https://img.shields.io/packagist/v/mendesalexandre/numero-area-extenso.svg?style=flat-square)](https://packagist.org/packages/mendesalexandre/numero-area-extenso)
[![Total Downloads](https://img.shields.io/packagist/dt/mendesalexandre/numero-area-extenso.svg?style=flat-square)](https://packagist.org/packages/mendesalexandre/numero-area-extenso)

Biblioteca PHP especializada para conversão de números e áreas para formato por extenso, ideal para geração de documentos imobiliários, escrituras e registros.

## Características

- Conversão de áreas em metros quadrados, com a fração por extenso em cm² ou decomposta em dm² e cm²
- Conversão de alqueires regionais para m² e de hectares para hectares, ares e centiares por extenso
- Conversão de números simples para extenso
- Suporte a palavra feminina/masculina
- Singular/plural automático das unidades de medida
- Formatação adequada para documentos oficiais ("um mil" em vez de "mil")
- Zero dependências externas
- PSR-4 compatível
- Testado com PHPUnit

## Instalação

```bash
composer require mendesalexandre/numero-area-extenso
```

### Atualização da série 1.1 para a 1.2

Quem já chama `converteAreaCompleta()` continua recebendo a fração em cm². Para detectar erros de digitação em formulários, troque a chamada por `converteAreaCompletaEstrita()` e trate `InvalidArgumentException` antes de emitir o documento. A versão 1.2 também acrescenta dm², hectares e alqueires regionais. Veja os detalhes no [changelog](CHANGELOG.md).

## Uso

```php
use NumeroAreaExtenso\NumeroAreaPorExtenso;

// Área completa (metros quadrados + centímetros quadrados)
NumeroAreaPorExtenso::converteAreaCompleta('1207,35');
// "um mil, duzentos e sete metros quadrados, três mil e quinhentos centímetros quadrados"

NumeroAreaPorExtenso::converteAreaCompleta('360,00');
// "trezentos e sessenta metros quadrados"

// Aceita formatação com ponto de milhares
NumeroAreaPorExtenso::converteAreaCompleta('1.500,75');
// "um mil e quinhentos metros quadrados, sete mil e quinhentos centímetros quadrados"

// Apenas metros quadrados
NumeroAreaPorExtenso::converteMetrosQuadrados(250);
// "duzentos e cinquenta metros quadrados"

NumeroAreaPorExtenso::converteMetrosQuadrados(1);
// "um metro quadrado"

// Área em m² com a fração decomposta em dm² e cm² (1 dm² = 100 cm²)
NumeroAreaPorExtenso::converteAreaComDecimetros('26,285');
// "vinte e seis metros quadrados, vinte e oito decímetros quadrados, cinquenta centímetros quadrados"

// Quantidade já expressa em dm²
NumeroAreaPorExtenso::converteDecimetrosQuadrados(35);
// "trinta e cinco decímetros quadrados"

// Apenas centímetros quadrados
NumeroAreaPorExtenso::converteCentimetrosQuadrados(1500);
// "um mil e quinhentos centímetros quadrados"

// Números simples (lotes, quadras, etc.)
NumeroAreaPorExtenso::converteNumero(15);
// "quinze"

NumeroAreaPorExtenso::converteNumero(1000);
// "um mil"

// Forma feminina
NumeroAreaPorExtenso::converteNumero(1, true);
// "uma"

NumeroAreaPorExtenso::converteNumero(301, true);
// "trezentas e uma"

// Remover formatação de números brasileiros
NumeroAreaPorExtenso::removerFormatacaoNumero('R$ 1.000,50');
// "1000.50"
```

## Validação de áreas digitadas

Para gerar documentos a partir de dados digitados, use `converteAreaCompletaEstrita()` (m² e cm²) ou `converteAreaComDecimetrosEstrita()` (m², dm² e cm²). Ambas lançam `InvalidArgumentException` quando a entrada precisa de correção.

O formato é brasileiro. Informe de 1 a 15 dígitos inteiros, com pontos opcionais em grupos de três, e use vírgula para separar de 1 a 4 casas decimais. Por exemplo, `1.234` representa mil duzentos e trinta e quatro e `1,234` representa um inteiro e 234 milésimos. Espaços, sinais, sufixos de unidade, casas excedentes e entradas como `12,3,4` e `12.34` são rejeitados.

```php
use NumeroAreaExtenso\NumeroAreaPorExtenso;

try {
    $extenso = NumeroAreaPorExtenso::converteAreaCompletaEstrita('12,3,4');
} catch (\InvalidArgumentException $erro) {
    // Exiba a mensagem no campo de área para que a pessoa corrija o valor.
    $mensagemDoCampo = $erro->getMessage();
}
```

## Áreas rurais

`converteAreaEmHectares()` recebe a área em hectares e aplica a mesma validação estrita. Um hectare equivale a 100 ares ou 10.000 centiares. A saída omite unidades zeradas e escreve a área nula como “zero hectares”.

```php
NumeroAreaPorExtenso::converteAreaEmHectares('12,3456');
// "doze hectares, trinta e quatro ares e cinquenta e seis centiares"
```

### Exemplos em hectares

Use `converteAreaEmHectares()` com os argumentos da primeira coluna.

| Argumentos | Resultado |
|---|---|
| `'0'` | zero hectares |
| `'0,0001'` | um centiare |
| `'0,01'` | um are |
| `'0,25'` | vinte e cinco ares |
| `'1,0001'` | um hectare e um centiare |
| `'1.250,75'` | um mil, duzentos e cinquenta hectares e setenta e cinco ares |

### Alqueires regionais

Escolha a convenção usada no documento. O nome do estado, sozinho, pode ser insuficiente para identificar a medida. O segundo argumento de `alqueiresParaMetrosQuadrados()` é obrigatório.

| Tipo aceito | Área de 1 alqueire | Em hectares |
|---|---:|---:|
| `paulista` | 24.200 m² | 2,42 ha |
| `mineiro` | 48.400 m² | 4,84 ha |
| `goiano` | 48.400 m² | 4,84 ha |
| `baiano` | 96.800 m² | 9,68 ha |
| `do-norte` | 27.225 m² | 2,7225 ha |

Equivalências adotadas conforme as tabelas de medidas agrárias. [Unesp, unidades de superfície](https://repositorio.unesp.br/server/api/core/bitstreams/59f8e13f-66d2-42f8-891a-9c9a30ca6a56/content#page=44) · [CRECI-SC, medidas](https://www.creci-sc.gov.br/p/informacoes-uteis/medidas/9/)

No PHP 8.1 ou superior, passe um caso de `TipoAlqueire` diretamente. O editor pode completar `Paulista`, `Mineiro`, `Goiano`, `Baiano` e `DoNorte`. Para PHP 7.4 ou 8.0, passe a string da tabela, por exemplo `'do-norte'`.

```php
use NumeroAreaExtenso\NumeroAreaPorExtenso;
use NumeroAreaExtenso\TipoAlqueire;

NumeroAreaPorExtenso::alqueiresParaMetrosQuadrados('2', TipoAlqueire::Paulista);
// "48400"

// Valores para um seletor de formulário
$opcoes = array_column(TipoAlqueire::cases(), 'value');

// Validar o valor enviado pelo formulário
$tipo = TipoAlqueire::tryFrom('do-norte'); // TipoAlqueire::DoNorte
$invalido = TipoAlqueire::tryFrom('paulsita'); // null
```

A quantidade segue o formato estrito brasileiro. O resultado é uma string em m², com vírgula decimal, até quatro casas e sem separadores de milhares. Você pode passá-la diretamente a um dos conversores por extenso.

```php
use NumeroAreaExtenso\NumeroAreaPorExtenso;

$metros = NumeroAreaPorExtenso::alqueiresParaMetrosQuadrados('0,5', 'do-norte');
// "13612,5"

$texto = NumeroAreaPorExtenso::converteAreaComDecimetrosEstrita($metros);
// "treze mil, seiscentos e doze metros quadrados, cinquenta decímetros quadrados"
```

### Exemplos de alqueires para m²

Use `alqueiresParaMetrosQuadrados()` com os argumentos da primeira coluna.

| Argumentos | Resultado |
|---|---|
| `'0', 'paulista'` | 0 |
| `'0,5', 'paulista'` | 12100 |
| `'2', 'mineiro'` | 96800 |
| `'2,5', 'goiano'` | 121000 |
| `'1,25', 'baiano'` | 121000 |
| `'0,5', 'do-norte'` | 13612,5 |
| `'0,0001', 'do-norte'` | 2,7225 |
| `'1.000', 'paulista'` | 24200000 |

### Exemplos de erros de entrada

Cada chamada abaixo lança `InvalidArgumentException`. O sistema que recebe o dado pode apresentar a mensagem no campo de quantidade ou no seletor do tipo de alqueire.

| Chamada | O que corrigir |
|---|---|
| `alqueiresParaMetrosQuadrados('1,2,3', 'mineiro')` | Corrigir a vírgula repetida na quantidade. |
| `alqueiresParaMetrosQuadrados('1.25', 'paulista')` | Escrever um alqueire e um quarto como `1,25`. |
| `alqueiresParaMetrosQuadrados('1', 'alqueire')` | Selecionar uma das convenções da tabela. |
| `alqueiresParaMetrosQuadrados('1,12345', 'baiano')` | Conferir a precisão na origem. A entrada admite até quatro casas. |
| `alqueiresParaMetrosQuadrados('11.000.000.000', 'baiano')` | Conferir a grandeza. A saída admite até 15 dígitos inteiros em m². |

### Exemplos de áreas urbanas com decímetros

Use `converteAreaComDecimetrosEstrita()` com os argumentos da primeira coluna.

| Argumentos | Resultado |
|---|---|
| `'0,0001'` | zero metros quadrados, um centímetro quadrado |
| `'1,01'` | um metro quadrado, um decímetro quadrado |
| `'1,0101'` | um metro quadrado, um decímetro quadrado, um centímetro quadrado |
| `'26,285'` | vinte e seis metros quadrados, vinte e oito decímetros quadrados, cinquenta centímetros quadrados |
| `'1.500,00'` | um mil e quinhentos metros quadrados |

## Exemplo prático - Documento imobiliário

```php
use NumeroAreaExtenso\NumeroAreaPorExtenso;

$lote = 7;
$quadra = 12;
$area = '450,75';

$texto = sprintf(
    'LOTE %d (%s), QUADRA %d (%s), com área de %s m² (%s)',
    $lote,
    NumeroAreaPorExtenso::converteNumero($lote),
    $quadra,
    NumeroAreaPorExtenso::converteNumero($quadra),
    $area,
    NumeroAreaPorExtenso::converteAreaCompleta($area)
);

// LOTE 7 (sete), QUADRA 12 (doze), com área de 450,75 m²
// (quatrocentos e cinquenta metros quadrados, sete mil e quinhentos centímetros quadrados)
```

Veja mais exemplos em [`examples/documento-imobiliario.php`](examples/documento-imobiliario.php).

## Desenvolvimento e verificações SAEB

A biblioteca suporta PHP 7.4 ou superior. O lockfile fixa as ferramentas de desenvolvimento e o Composer resolve suas versões para PHP 7.4.33. A CI executa os comandos abaixo em PHP 7.4.33 e 8.5.13.


```bash
composer validate --strict
composer install
composer check-platform-reqs
composer lint
composer audit --locked
composer test
```

O arquivo `saeb.json` descreve os controles da biblioteca. Para validar os metadados com Python 3.12+ e o checkout autorizado do `projeto-saeb` no diretório vizinho, execute na raiz do pacote:

```sh
PYTHONPATH=../projeto-saeb python3 -B -m saeb validate-config .
PYTHONPATH=../projeto-saeb python3 -B -m saeb audit . --config saeb.json
```

O auditor verifica o índice Git e exige checkout limpo. Os comandos de lint, dependências e testes são executados separadamente pela CI.

## Licença

MIT
