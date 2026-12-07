# Changelog

Todas as mudanças notáveis neste projeto serão documentadas neste arquivo.

O formato é baseado em [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
e este projeto adere ao [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Planejado

- Localização para outros idiomas
- CLI tool para conversões rápidas
- Plugin para editores de texto

## [1.2.0] - 2026-12-07

### Áreas e medidas

- `converteAreaCompletaEstrita()` e `converteAreaComDecimetrosEstrita()` validam áreas em formato brasileiro. Erros como `12,3,4`, agrupamentos incorretos e frações com mais de quatro casas lançam `InvalidArgumentException`.
- `converteAreaComDecimetros()` decompõe a área em m², dm² e cm². `converteDecimetrosQuadrados()` escreve uma quantidade inteira já expressa em dm².
- `converteAreaEmHectares()` escreve hectares, ares e centiares por extenso com validação estrita.
- `alqueiresParaMetrosQuadrados()` converte as convenções paulista, mineira, goiana, baiana e do Norte em uma string de m². O tipo pode ser passado por string ou, a partir do PHP 8.1, pelo enum `TipoAlqueire`.

### Correções

- Strings numéricas como `'123'` passam a funcionar nos métodos de números e unidades de área que podiam lançar `TypeError`.
- A concordância de milhão, bilhão e trilhão foi corrigida para contagens femininas. Por exemplo, `2000001` produz “dois milhões e uma”.

### Desenvolvimento e adoção

- O README reúne equivalências regionais com fontes, exemplos de conversão e tratamento de erros de digitação.
- A configuração SAEB, o lockfile de desenvolvimento e o workflow de CI documentam e automatizam verificações de sintaxe, plataforma, dependências e testes para PHP 7.4.33 e 8.5.13.

## [1.1.2] - 2026-06-26

### Corrigido

- `converteAreaCompleta()` calculava o cm² errado quando a área tinha mais de
  2 casas decimais (ex.: memoriais de condomínio com "111,620" / "26,285").
  Antes assumia 2 casas e multiplicava por 100, gerando valores absurdos
  ("sessenta e dois mil cm²"). Agora normaliza a fração decimal para 4 dígitos
  (1 m² = 10.000 cm²), tratando de 1 a 4+ casas corretamente:
  "111,620" → 6.200 cm², "26,285" → 2.850 cm², "28,653" → 6.530 cm².
  Totalmente retrocompatível com as áreas de 2 casas.

## [1.1.1] - 2026-06-26

### Corrigido

- Conjunção entre o grupo dos milhares e o último grupo. Antes ligava sempre com
  "e" (ex.: "dois mil e trezentos e quatorze"). Agora segue a norma do português:
  usa "e" apenas quando o último grupo é menor que 100 ("dois mil e quatorze") ou
  é centena exata ("dois mil e trezentos"); usa vírgula quando o último grupo é
  composto ("dois mil, trezentos e quatorze" / "dois mil, quatrocentos e oitenta e três").
- Mesma regra aplicada a números com 3+ grupos
  ("um milhão, duzentos e trinta e quatro mil, quinhentos e sessenta e sete").

## [1.0.0] - 2024-07-04

### Adicionado

- Conversão completa de áreas para extenso (`converteAreaCompleta()`)
- Conversão de números simples para extenso (`converteNumero()`)
- Conversão específica de metros quadrados (`converteMetrosQuadrados()`)
- Conversão específica de centímetros quadrados (`converteCentimetrosQuadrados()`)
- Suporte a palavra feminina/masculina
- Remoção automática de formatação de números
- Documentação completa com exemplos
- Testes unitários abrangentes (100% coverage)
- Compatibilidade PSR-4
- Namespace `NumeroAreaExtenso`

### Características

- Zero dependências externas
- PHP 7.4+ compatível
- Ideal para documentos imobiliários
- Formatação adequada para escrituras e registros
- Performance otimizada para números grandes
- Tratamento robusto de edge cases
