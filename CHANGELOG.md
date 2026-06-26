# Changelog

Todas as mudanças notáveis neste projeto serão documentadas neste arquivo.

O formato é baseado em [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
e este projeto adere ao [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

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

## [Unreleased]

### Planejado

- Suporte a outras unidades de medida (hectares, alqueires)
- Localização para outros idiomas
- CLI tool para conversões rápidas
- Plugin para editores de texto
